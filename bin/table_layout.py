"""Выставляет ширину столбцов и точки переноса длинных идентификаторов в таблицах документации."""

import re
from html import escape, unescape
import os
from pathlib import Path
from urllib.parse import quote


def wrap_russian(match):
    word = match.group()
    if len(word) < 8:
        return word
    vowels = "аеёиоуыэюя"
    cuts = []
    start = 0
    while len(word) - start > 7:
        options = [
            i
            for i in range(start + 3, min(start + 7, len(word) - 2))
            if any(c in vowels for c in word[start:i].lower())
            and any(c in vowels for c in word[i:].lower())
            and word[i].lower() not in "ьъй"
            and word[i - 1].lower() in vowels + "йь"
        ]
        if not options:
            options = [
                i
                for i in range(start + 3, min(start + 7, len(word) - 2))
                if any(c in vowels for c in word[start:i].lower())
                and any(c in vowels for c in word[i:].lower())
                and word[i].lower() not in "ьъй"
            ]
        if not options:
            break
        cut = min(options, key=lambda i: abs(i - start - 4))
        cuts.append(word[start:cut])
        start = cut
    return "&shy;".join(cuts + [word[start:]])


def wrap_text(content):
    content = content.replace("<wbr>", "").replace("&shy;", "")
    # Пробелы между значениями ENUM сохраняют SQL и позволяют переносить строку.
    content = re.sub(r"(&#x27;|&#39;|'),(?=&#x27;|&#39;|')", r"\1, ", content)
    parts = re.split(r"(<[^>]*>|&(?:#\d+|#x[\da-fA-F]+|\w+);)", content)
    code = False
    for i, part in enumerate(parts):
        if part.startswith("<"):
            if part.startswith("<code"):
                code = True
            elif part.startswith("</code"):
                code = False
        elif not code and not part.startswith("&"):
            parts[i] = re.sub(r"[А-ЯЁа-яё]{8,}", wrap_russian, part)
    return "".join(parts)


def short_path(label):
    name = label.rstrip("/").rsplit("/", 1)[-1]
    stem, dot, suffix = name.rpartition(".")
    if dot and stem and len(suffix) <= 5:
        name = stem
    if len(name) <= 9:
        return name
    return name[:5] + "…" + name[-2:]


def compact_paths(content, source):
    def link(hit):
        attrs, body = hit.groups()
        value = unescape(re.sub(r"<[^>]*>", "", body)).strip()
        if (
            not (re.search(r"[/\\._?]", value) and len(value) >= 8 and " " not in value)
            and "title=" not in attrs
        ):
            return hit.group()
        previous = re.search(r' title="([^"]+)"', attrs)
        if previous and ("schema.sql" in attrs and "/" not in previous[1]):
            return hit.group()
        if previous:
            value = unescape(previous[1])
            attrs = attrs[: previous.start()] + attrs[previous.end() :]
        if not re.search(r"[/\\._?]", value) or " " in value:
            return hit.group()
        label = "Открыть" if "?" in value else short_path(value.replace("\\", "/"))
        return f'<a{attrs} title="{escape(value, quote=True)}">{escape(label)}</a>'

    chunks = re.split(r"(<a\b[^>]*>.*?</a>)", content, flags=re.S)
    root = Path(__file__).resolve().parents[1]
    for i, chunk in enumerate(chunks):
        if i % 2:
            chunks[i] = re.sub(r"<a\b([^>]*)>(.*?)</a>", link, chunk, flags=re.S)
            continue

        def code(hit):
            value = unescape(hit[1]).strip()
            if (
                source.name in {"DATABASE.md", "DATA_MODEL.md"}
                and len(value) > 9
                and re.fullmatch(r"[A-Za-z][A-Za-z0-9_.]*", value)
                and ("_" in value or "." in value)
            ):
                schemas = [root / "database/schema.sql", root / "migrations/schema.sql"]
                schema = next((item for item in schemas if item.is_file()), None)
                if schema:
                    rel = os.path.relpath(schema, source.parent).replace("\\", "/")
                    label = escape(value.replace("_", " ").replace(".", " · "))
                    return f'<a href="{rel}" title="{escape(value, quote=True)}">{label}</a>'
            if (
                len(value) <= 11
                or "<" in value
                or re.search(r"\s", value)
                or not re.search(r"[/_.]", value)
            ):
                return hit.group()
            path = value.replace("\\", "/")
            if "?" in path or "://" in path:
                return hit.group()
            for directory in (source.parent, root, root / "web"):
                target = (directory / path.lstrip("/")).resolve()
                try:
                    if not target.is_relative_to(root) or not target.exists():
                        continue
                except OSError:
                    continue
                rel = quote(
                    os.path.relpath(target, source.parent).replace("\\", "/"),
                    safe="._-/",
                )
                return f'<a href="{rel}" title="{escape(value, quote=True)}">{escape(short_path(path))}</a>'
            return hit.group()

        chunks[i] = re.sub(r"<code>(.*?)</code>", code, chunk, flags=re.S)
    return "".join(chunks)


def combine_columns(block):
    labels = tuple(
        unescape(re.sub("<[^>]+>", "", part)).replace("\xad", "").strip()
        for part in re.findall(r"<th\b[^>]*>(.*?)</th>", block, re.S)
    )
    layouts = {
        ("Файл", "Назначение", "Тип"): ("Путь", "Назначение"),
    }
    if labels not in layouts or re.search(r"\b(?:colspan|rowspan)=", block):
        return block
    first, last = layouts[labels]
    rows = []
    for row in re.findall(r"<tr\b[^>]*>(.*?)</tr>", block, re.S):
        cells = re.findall(r"<td\b[^>]*>(.*?)</td>", row, re.S)
        if not cells:
            continue
        if len(cells) != 3:
            return block
        a, b, c = cells
        right = b + " (" + c + ")"
        rows.append(
            '<tr><td align="left" valign="top">'
            + a
            + '</td><td align="left" valign="top">'
            + right
            + "</td></tr>"
        )
    return (
        '<table width="100%"><thead><tr><th width="330" align="left">'
        + first
        + '</th><th width="670" align="left">'
        + last
        + "</th></tr></thead><tbody>\n"
        + "\n".join(rows)
        + "\n</tbody></table>"
    )


def responsive_tables(markdown, source):
    def table(match):
        block = combine_columns(match.group())
        headings = re.findall(r"<th\b([^>]*)>", block)
        if len(headings) not in (2, 3):
            return block
        weights = [re.search(r'\bwidth="(\d+)"', heading) for heading in headings]
        if not all(weights):
            return block
        widths = [int(weight.group(1)) // 10 for weight in weights]
        if sum(widths) != 100:
            return block
        block = re.sub(
            r"(<th\b[^>]*>)(.*?)(</th>)",
            lambda m: (
                m[1]
                + (
                    m[2].replace("<wbr>", "").replace("&shy;", "")
                    if len(widths) == 2
                    and m[2].replace("<wbr>", "").replace("&shy;", "")
                    in {"Путь", "Назначение", "Технология", "Применение", "Компонент"}
                    else wrap_text(m[2])
                )
                + m[3]
            ),
            block,
            flags=re.S,
        )

        def row(hit):
            cells = list(re.finditer(r"<td\b([^>]*)>(.*?)</td>", hit.group(), re.S))
            column = iter(widths) if len(cells) == len(widths) else None

            def cell(c):
                attrs = re.sub(r'\s+width="[^"]+"', "", c[1])
                size = f' width="{next(column)}%"' if column else ""
                return (
                    f"<td{attrs}{size}>"
                    + wrap_text(compact_paths(c[2], source))
                    + "</td>"
                )

            return re.sub(r"<td\b([^>]*)>(.*?)</td>", cell, hit.group(), flags=re.S)

        return re.sub(r"<tr\b[^>]*>.*?</tr>", row, block, flags=re.S)

    return re.sub(
        r"<table\b[^>]*>(?:(?!<table\b).)*?</table>", table, markdown, flags=re.S
    )

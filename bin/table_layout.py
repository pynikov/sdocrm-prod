"""Выставляет ширину столбцов и точки переноса длинных идентификаторов в таблицах документации."""

import re


def wrap_identifier(match):
    token = match.group()
    if len(token) <= 6:
        return token
    parts = re.split(r"(?<=[/_.\\:#?-])(?=.)|(?<=[a-z])(?=[A-Z])", token)
    if len(parts) == 1 and len(token) < 8:
        return token
    pieces = []
    for part in parts:
        if len(part) > 7:
            pieces.extend(part[i : i + 5] for i in range(0, len(part), 5))
        else:
            pieces.append(part)
    return "<wbr>".join(pieces)


def wrap_russian(match):
    word = match.group()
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
    return "<wbr>".join(cuts + [word[start:]])


def wrap_text(content):
    parts = re.split(
        r"(<[^>]*>|&(?:#\d+|#x[\da-fA-F]+|\w+);)", content.replace("<wbr>", "")
    )
    for i in range(0, len(parts), 2):
        segment = re.sub(r"[A-Za-z0-9][A-Za-z0-9_./:\\?#-]*", wrap_identifier, parts[i])
        segment = re.sub(r"[А-ЯЁа-яё]{8,}", wrap_russian, segment)
        parts[i] = re.sub(r"(?<=[,(=+])|(?=\()", "<wbr>", segment)
    for i in range(1, len(parts), 2):
        if parts[i] == "&amp;":
            parts[i] += "<wbr>"
    return "".join(parts)


def responsive_tables(markdown):
    def table(match):
        block = match.group()
        headings = re.findall(r"<th\b([^>]*)>", block)
        if len(headings) not in (2, 3):
            return block
        weights = [re.search(r'\bwidth="(\d+)"', heading) for heading in headings]
        if not all(weights):
            return block
        widths = [int(weight.group(1)) // 10 for weight in weights]
        if sum(widths) != 100:
            return block

        def heading(tag):
            title = tag[2].replace("<wbr>", "")
            common = {"Путь", "Назначение", "Технология", "Применение", "Компонент"}
            if len(widths) != 2 or title not in common:
                title = wrap_text(title)
            return tag[1] + title + tag[3]

        block = re.sub(r"(<th\b[^>]*>)(.*?)(</th>)", heading, block, flags=re.S)

        def row(hit):
            cells = list(re.finditer(r"<td\b([^>]*)>(.*?)</td>", hit.group(), re.S))
            column = iter(widths) if len(cells) == len(widths) else None

            def cell(c):
                attrs = re.sub(r'\s+width="[^"]+"', "", c[1])
                size = f' width="{next(column)}%"' if column else ""
                return f"<td{attrs}{size}>" + wrap_text(c[2]) + "</td>"

            return re.sub(r"<td\b([^>]*)>(.*?)</td>", cell, hit.group(), flags=re.S)

        return re.sub(r"<tr\b[^>]*>.*?</tr>", row, block, flags=re.S)

    return re.sub(
        r"<table\b[^>]*>(?:(?!<table\b).)*?</table>", table, markdown, flags=re.S
    )

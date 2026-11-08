<?php
/** Accept ISO or Russian dates without silently normalizing invalid dates. */
function formatDateForDatabase($date): string {
    if (!is_scalar($date) && $date !== null) throw new InvalidArgumentException('Некорректная дата.');
    $date=trim((string)$date);
    if($date==='')return '';
    if(preg_match('/^(\d{4})-(\d{2})-(\d{2})$/',$date,$m)){$year=(int)$m[1];$month=(int)$m[2];$day=(int)$m[3];}
    elseif(preg_match('/^(\d{1,2})\.(\d{1,2})\.(\d{4})$/',$date,$m)){$day=(int)$m[1];$month=(int)$m[2];$year=(int)$m[3];}
    else throw new InvalidArgumentException('Введите дату в формате ДД.ММ.ГГГГ или ГГГГ-ММ-ДД.');
    if($year<1000 || !checkdate($month,$day,$year))throw new InvalidArgumentException('Такой календарной даты не существует.');
    return sprintf('%04d-%02d-%02d',$year,$month,$day);
}
function formatDateForDisplay($date): string {
    if(!$date || $date==='0000-00-00')return '';
    try{return DateTimeImmutable::createFromFormat('!Y-m-d',formatDateForDatabase($date))->format('d.m.Y');}
    catch(InvalidArgumentException $e){return (string)$date;}
}
function getCurrentDateFormatted(): string { return date('d.m.Y'); }

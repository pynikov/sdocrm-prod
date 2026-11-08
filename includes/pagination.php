<?php
function getPaginationLimit() {
    require_once __DIR__ . '/settings.php';
    return max(1, min(1000, (int)getSetting('pagination_limit', '100')));
}
function getPaginationOffset($page, $limit) { return (max(1, (int)$page)-1) * max(1, (int)$limit); }
function getTotalPages($totalRecords, $limit) { return (int)ceil(max(0, (int)$totalRecords) / max(1, (int)$limit)); }
function renderPagination($currentPage, $totalPages, $baseUrl, $queryParams = [], $totalRecords = null) {
    $totalPages = max(0, (int)$totalPages);
    if ($totalPages <= 1) return '';
    $currentPage = max(1, min($totalPages, (int)$currentPage));
    $html = '<div class="pagination-wrapper"><nav class="pagination" aria-label="Страницы журнала">';
    if ($currentPage > 1) $html .= '<a class="pagination-btn" href="'.h(buildPaginationUrl($baseUrl,$currentPage-1,$queryParams)).'">« Предыдущая</a>';
    $pages = array_unique(array_merge([1,$totalPages], range(max(1,$currentPage-2),min($totalPages,$currentPage+2)))); sort($pages); $previous=0;
    foreach ($pages as $page) {
        if ($previous && $page > $previous+1) $html .= '<span class="pagination-dots" aria-hidden="true">…</span>';
        $html .= $page === $currentPage ? '<span class="pagination-number pagination-current" aria-current="page">'.$page.'</span>' : '<a class="pagination-number" href="'.h(buildPaginationUrl($baseUrl,$page,$queryParams)).'">'.$page.'</a>';
        $previous=$page;
    }
    if ($currentPage < $totalPages) $html .= '<a class="pagination-btn" href="'.h(buildPaginationUrl($baseUrl,$currentPage+1,$queryParams)).'">Следующая »</a>';
    $html .= '</nav><div class="pagination-info">';
    if ($totalRecords !== null) {
        $limit=getPaginationLimit(); $total=max(0,(int)$totalRecords);
        $start=$total ? ($currentPage-1)*$limit+1 : 0; $end=min($currentPage*$limit,$total);
        $html .= "Записи {$start}–{$end} из {$total}";
    } else $html .= "Страница $currentPage из $totalPages";
    return $html.'</div></div>';
}
function buildPaginationUrl($baseUrl, $page, $queryParams = []) { $queryParams['page']=max(1,(int)$page); return $baseUrl.'?'.http_build_query($queryParams); }
function getCurrentPage() { return max(1,(int)($_GET['page']??1)); }


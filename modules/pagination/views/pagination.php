<?php
if ($include_showing_statement && $total_rows > 0) {
    $showing_start = (($current_page - 1) * $limit) + 1;
    $showing_end = min($current_page * $limit, $total_rows);
    echo '<p class="showing-statement">Showing ' . $record_name_plural . ' ' . number_format($showing_start) . ' to ' . number_format($showing_end) . ' of ' . number_format($total_rows) . '.</p>';
}

if ($total_pages > 1) {
    echo '<nav class="pagination">';
    echo '<ul class="pagination-list">';
    
    foreach ($pagination_links as $link) {
        if ($link['type'] === 'ellipsis') {
            echo '<li class="pagination-ellipsis"><span>' . $link['label'] . '</span></li>';
        } elseif ($link['type'] === 'prev') {
            echo '<li class="pagination-prev"><a href="' . $link['url'] . '">' . $link['label'] . '</a></li>';
        } elseif ($link['type'] === 'next') {
            echo '<li class="pagination-next"><a href="' . $link['url'] . '">' . $link['label'] . '</a></li>';
        } else {
            $class = $link['is_current'] ? 'pagination-link active' : 'pagination-link';
            echo '<li><a href="' . $link['url'] . '" class="' . $class . '">' . $link['label'] . '</a></li>';
        }
    }
    
    echo '</ul>';
    echo '</nav>';
}
?>

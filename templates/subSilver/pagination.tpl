<nav class="forum-pagination d-flex flex-wrap align-items-center gap-2" aria-label="{L_GOTO_PAGE}">
<span class="forum-pagination-label">{L_GOTO_PAGE}</span>
<ul class="pagination mb-0">
<!-- BEGIN pages -->
<!-- BEGIN begin --><li class="page-item"><a class="page-link" href="{pages.begin.URL}" title="{L_BACK}" aria-label="{L_BACK}">&laquo;</a></li><!-- END begin -->
<!-- BEGIN onpage --><li class="page-item active"><span class="page-link" aria-current="page">{pages.onpage.NUMBER}</span></li><!-- END onpage -->
<!-- BEGIN page --><li class="page-item"><a class="page-link" href="{pages.page.URL}">{pages.page.NUMBER}</a></li><!-- END page -->
<!-- BEGIN separator --><li class="page-item forum-pagination-gap" aria-hidden="true"></li><!-- END separator -->
<!-- BEGIN allpages --><li class="page-item"><a class="page-link" name="ada" href="#" onclick="show_pagina(event); return false;" title="{L_ALL_AVAILABLE}" aria-label="{L_ALL_AVAILABLE}">&laquo;&raquo;</a></li><!-- END allpages -->
<!-- BEGIN end --><li class="page-item"><a class="page-link" href="{pages.end.URL}" title="{L_NEXT}" aria-label="{L_NEXT}">&raquo;</a></li><!-- END end -->
<!-- END pages -->
</ul>
</nav>

<nav class="forum-breadcrumb mb-3" aria-label="{L_INDEX}">
	<a href="{U_INDEX}" class="nav">{L_INDEX}</a>
</nav>

<form action="{S_SEARCH_ACTION}" method="POST" class="forum-search-form">
	<section class="card forum-search-card mb-3" aria-labelledby="search-query-title">
		<h2 id="search-query-title" class="card-header">{L_SEARCH_QUERY}</h2>
		<div class="card-body">
			<!-- BEGIN enable_search -->
			<div class="row g-3 mb-3">
				<div class="col-12 col-lg-5">
					<label class="form-label" for="search-keywords">{L_SEARCH_KEYWORDS}:</label>
					<div class="form-text">{L_SEARCH_KEYWORDS_EXPLAIN}</div>
				</div>
				<div class="col-12 col-lg-7">
					<input type="text" class="form-control post" id="search-keywords" name="search_keywords" onFocus="Active(this)" onBlur="NotActive(this)">
					<div class="d-flex flex-wrap gap-3 mt-2">
						<div class="form-check">
							<input class="form-check-input" type="radio" id="search-any-terms" name="search_terms" value="any" checked="checked">
							<label class="form-check-label" for="search-any-terms">{L_SEARCH_ANY_TERMS}</label>
						</div>
						<div class="form-check">
							<input class="form-check-input" type="radio" id="search-all-terms" name="search_terms" value="all">
							<label class="form-check-label" for="search-all-terms">{L_SEARCH_ALL_TERMS}</label>
						</div>
					</div>
				</div>
			</div>
			<!-- END enable_search -->
			<div class="row g-3">
				<div class="col-12 col-lg-5">
					<label class="form-label" for="search-author">{L_SEARCH_AUTHOR}:</label>
					<div class="form-text">{L_SEARCH_AUTHOR_EXPLAIN} {U_SEARCH_USERS}</div>
				</div>
				<div class="col-12 col-lg-7">
					<input type="text" class="form-control post" id="search-author" name="search_author" onFocus="Active(this)" onBlur="NotActive(this)">
				</div>
			</div>
		</div>
	</section>

	<section class="card forum-search-card mb-3" aria-labelledby="search-options-title">
		<h2 id="search-options-title" class="card-header">{L_SEARCH_OPTIONS}</h2>
		<div class="card-body">
			<div class="row g-3">
				<div class="col-12 col-lg-6">
					<label class="form-label" for="search-where">{L_FORUM}:</label>
					<select class="form-select post" name="search_where" id="search-where" size="7">{S_FORUM_OPTIONS}</select>
				</div>
				<div class="col-12 col-lg-6">
					<label class="form-label" for="search-time">{L_SEARCH_PREVIOUS}</label>
					<select class="form-select post mb-2" name="search_time" id="search-time">{S_TIME_OPTIONS1}</select>
					<div class="form-check">
						<input class="form-check-input" type="radio" name="search_fields" id="search-fields-all" value="all" checked="checked">
						<label class="form-check-label" for="search-fields-all">{L_SEARCH_MESSAGE_TITLE}</label>
					</div>
					<div class="form-check">
						<input class="form-check-input" type="radio" name="search_fields" id="search-fields-message" value="msgonly">
						<label class="form-check-label" for="search-fields-message">{L_SEARCH_MESSAGE_ONLY}</label>
					</div>
					<div class="form-check">
						<input class="form-check-input" type="radio" name="search_fields" id="search-fields-title" value="titleonly">
						<label class="form-check-label" for="search-fields-title">{L_SEARCH_TITLE_ONLY}</label>
					</div>
					<div class="form-check">
						<input class="form-check-input" type="radio" name="search_fields" id="search-fields-title-extra" value="title_e_only">
						<label class="form-check-label" for="search-fields-title-extra">{L_SEARCH_TITLE_E_ONLY}</label>
					</div>
				</div>
				<div class="col-12 col-md-6">
					<label class="form-label d-block">{L_DISPLAY_RESULTS}:</label>
					<div class="d-flex flex-wrap gap-3">
						<div class="form-check">
							<input class="form-check-input" type="radio" name="show_results" id="search-results-posts" value="posts">
							<label class="form-check-label" for="search-results-posts">{L_POSTS}</label>
						</div>
						<div class="form-check">
							<input class="form-check-input" type="radio" name="show_results" id="search-results-topics" value="topics" checked="checked">
							<label class="form-check-label" for="search-results-topics">{L_TOPICS}</label>
						</div>
					</div>
				</div>
				<div class="col-12 col-md-6">
					<label class="form-label" for="search-sort-by">{L_SORT_BY}:</label>
					<div class="row g-2 align-items-start">
						<div class="col-12 col-sm-6">
							<select class="form-select post" name="sort_by" id="search-sort-by" size="4">{S_SORT_OPTIONS}</select>
						</div>
						<div class="col-12 col-sm-6">
							<div class="form-check">
								<input class="form-check-input" type="radio" name="sort_dir" id="search-sort-asc" value="ASC">
								<label class="form-check-label" for="search-sort-asc">{L_SORT_ASCENDING}</label>
							</div>
							<div class="form-check">
								<input class="form-check-input" type="radio" name="sort_dir" id="search-sort-desc" value="DESC" checked="checked">
								<label class="form-check-label" for="search-sort-desc">{L_SORT_DESCENDING}</label>
							</div>
						</div>
					</div>
				</div>
				<div class="col-12 col-md-6">
					<label class="form-label" for="search-return-chars">{L_RETURN_FIRST}</label>
					<div class="input-group">
						<select class="form-select post" name="return_chars" id="search-return-chars">{S_CHARACTER_OPTIONS}</select>
						<span class="input-group-text">{L_CHARACTERS}</span>
					</div>
				</div>
			</div>
			<div class="d-grid d-sm-flex justify-content-sm-center mt-4">
				{S_HIDDEN_FIELDS}<button class="btn btn-primary liteoption" type="submit">{L_SEARCH}</button>
			</div>
		</div>
	</section>
</form>

<form action="{S_SEARCH_ACTION_LAST}" method="POST" class="forum-search-form">
	<section class="card forum-search-card mb-3" aria-labelledby="search-previous-title">
		<h2 id="search-previous-title" class="card-header">{L_SEARCH_PREVIOUS}</h2>
		<div class="card-body">
			<div class="row g-3 align-items-center">
				<div class="col-12 col-lg-5"><label class="form-label" for="search-previous-time">{L_SEARCH_POST_TIME}</label></div>
				<div class="col-12 col-lg-7">
					<select class="form-select gensmall mb-3" name="search_time" id="search-previous-time">{S_TIME_OPTIONS2}</select>
					<div class="d-flex flex-wrap align-items-center gap-3">
						<span class="form-label mb-0">{L_DISPLAY_RESULTS}:</span>
						<div class="form-check">
							<input class="form-check-input" type="radio" name="show_results" id="search-previous-posts" value="posts">
							<label class="form-check-label" for="search-previous-posts">{L_POSTS}</label>
						</div>
						<div class="form-check">
							<input class="form-check-input" type="radio" name="show_results" id="search-previous-topics" value="topics" checked="checked">
							<label class="form-check-label" for="search-previous-topics">{L_TOPICS}</label>
						</div>
					</div>
				</div>
			</div>
			<input type="hidden" name="return_chars" value="-1">
			<input type="hidden" name="sort_by" value="0">
			<input type="hidden" name="sort_dir" value="DESC">
			<div class="d-grid d-sm-flex justify-content-sm-center mt-4">
				<button class="btn btn-primary liteoption" type="submit">{L_SEARCH}</button>
			</div>
		</div>
	</section>
</form>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 my-3">
	<span class="gensmall">{S_TIMEZONE}</span>
	<div>{JUMPBOX}</div>
</div>

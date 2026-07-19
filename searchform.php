<?php
/**
 * Custom Search Form
 */
?>
<form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" style="max-width:500px; margin:0 auto; display:flex; gap:8px;">
    <input type="search" name="s" placeholder="Search articles..." value="<?php echo esc_attr(get_search_query()); ?>"
        style="flex:1; padding:12px 16px; font-size:15px; border:1px solid var(--border); border-radius:var(--radius-sm); outline:none; font-family:var(--font-primary);">
    <button type="submit" class="btn btn-primary" style="white-space:nowrap;">Search</button>
</form>

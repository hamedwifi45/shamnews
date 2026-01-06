
    <hr class="mt-5">
    <footer>
      <div class="container">
        <div class="row">
          <div class="col-md-3 col-sm-6">
            <h4 class="footer-title">
              من نحن
            </h4>
            <?php 
            if (is_active_sidebar('who_we_are')) {
              dynamic_sidebar('who_we_are');
            }
            ?>
          </div>
          <div class="col-md-3 col-sm-6">
            <h4 class="footer-title">
              تواصل معنا
            </h4>
            <?php 
            if (is_active_sidebar('connect')) {
              dynamic_sidebar('connect');
            }
            ?>
          </div>
          <div class="col-md-3 col-sm-6">
            <h4 class="footer-title">
              وسائل التواصل
            </h4>
            <?php 
            if (is_active_sidebar('communication')) {
              dynamic_sidebar('communication');
            }
            ?>
          </div>
          <div class="col-md-3 col-sm-6">
            <h4 class="footer-title">
              تابعنا على
            </h4>
           <?php 
            if (is_active_sidebar('social_media')) {
              dynamic_sidebar('social_media');
            }
            ?>
            
          </div>
        </div>
      </div>
    </footer>
	<?php wp_footer()?>
</body>
</html>

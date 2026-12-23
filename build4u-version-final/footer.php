<?php
/**
 * Shared site footer and the closing body and html tags.
 *
 * Footer links come from the menus (Appearance > Menus): footer-services, footer-company,
 * footer-resources and footer-legal. Footer styles: css/footer.css.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

// Keep template indentation out of the rendered footer.
ob_start();
?>
<?php if ( build4u_current_page() ) : ?>
<footer class="footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo footer-logo" aria-label="Build4U home"><?php echo build4u_brand_logo(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
        <p class="footer-about">
          We provide the CRM solution and connect it to your website, then build the website, search visibility, WhatsApp, social presence and follow-up that feed it.
        </p>
        <ul class="footer-contact">
          <li>
            <a href="mailto:support@build4u.in">support@build4u.in</a>
          </li>
          <li>
            <a href="tel:+917007607191">+91 700 760 7191</a>
          </li>
          <li>
            MIG-49, Barra-6, Kanpur (UP) 208027, India
          </li>
        </ul>
      </div>
      <nav aria-label="Services (footer)">
        <h3 class="footer-h">
          Services
        </h3>
        <?php build4u_render_footer_menu( 'footer-services' ); ?></nav>
      <nav aria-label="Company (footer)">
        <h3 class="footer-h">
          Company
        </h3>
        <?php build4u_render_footer_menu( 'footer-company' ); ?></nav>
      <nav aria-label="Resources (footer)">
        <h3 class="footer-h">
          Resources
        </h3>
        <?php build4u_render_footer_menu( 'footer-resources' ); ?></nav>
      <div class="footer-news">
        <h3 class="footer-h">
          Newsletter
        </h3>
        <p class="footer-about">
          Practical notes on CRM, websites, search behaviour and automation.
        </p>
        <form class="news-form">
          <label for="news-email" class="sr-only">Email address</label><input id="news-email" name="news-email" type="email" required="" placeholder="Your email" autoComplete="email"/><button type="submit" class="btn btn-primary btn-sm">Join</button>
        </form>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© <!-- --><?php echo esc_html( date( 'Y' ) ); ?><!-- --> Build4U.in. All rights reserved. Build4U.in is owned by ASRSBot Technology.</span>
      <div>
        <?php build4u_render_footer_menu( 'footer-legal', false ); ?></div>
    </div>
  </div>
</footer>
<?php endif; ?>
<button class="bar-top" type="button" aria-label="Back to top" title="Back to top" aria-hidden="true" inert>
  <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 19V5M6 11l6-6 6 6"/></svg>
</button>
<div class="scroll-progress" aria-hidden="true">
</div>

<?php if ( build4u_current_page() ) : ?>
<div class="modal-bg" id="contact" role="dialog" aria-modal="true" aria-labelledby="contact-title" aria-hidden="true">
  <div class="modal">
    <button class="modal-x" aria-label="Close"><svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6 6 18"></path></svg></button>
    <h3 id="contact-title">
      Connect with Build4U
    </h3>
    <p class="ctx">
      Inquiring regarding: <!-- -->. We connect via WhatsApp within minutes.
    </p>
    <form>
      <div class="field">
        <label for="cname">Your name</label><input id="cname" required="" placeholder="e.g. Rahul Sharma" value=""/>
      </div>
      <div class="field">
        <label for="cphone">WhatsApp phone number</label><input id="cphone" type="tel" required="" placeholder="+91 98765 43210" value=""/>
      </div>
      <div class="field">
        <label for="cservice">Primary objective</label><select id="cservice"><option selected="">Not sure yet</option><option>CRM4U – CRM Solution &amp; Integration</option><option>Website4U – Website Development</option><option>SEO4U – Search Engine Optimisation</option><option>WhatsApp4U – WhatsApp Business API</option><option>SMO4U – Social Media Optimisation</option><option>Marketing4U – Email Marketing</option></select>
      </div>
      <button type="submit" class="btn btn-primary btn-block btn-whatsapp">Start live WhatsApp chat <?php echo build4u_whatsapp_icon( 16 ); ?></button>
    </form>
  </div>
</div>
</div>
<?php endif; ?>

  
<?php
echo build4u_compact( ob_get_clean() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

wp_footer();
?>
</body>
</html>

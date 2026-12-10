<?php
/**
 * Shared site footer, mobile bar and the closing body and html tags.
 *
 * Footer links come from the menus (Appearance > Menus): footer-services, footer-company,
 * footer-resources and footer-legal. Footer styles: css/footer.css.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

if ( build4u_current_page() ) :
// Printed compact (no line breaks between tags), as the header is. See header.php.
ob_start();
?>
<footer class="footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <a href="/" class="logo footer-logo" aria-label="Build4U home"><span class="logo-mark"><svg viewBox="0 0 48 48" aria-hidden="true" focusable="false"><rect width="48" height="48" rx="13" fill="#0b1322"></rect><rect x="10" y="27" width="6" height="11" rx="3" fill="#00d2ff" opacity="0.4"></rect><rect x="18" y="21" width="6" height="17" rx="3" fill="#00d2ff" opacity="0.65"></rect><rect x="26" y="15" width="6" height="23" rx="3" fill="#00d2ff" opacity="0.85"></rect><rect x="34" y="8" width="6" height="30" rx="3" fill="#00d2ff"></rect></svg></span>Build4U</a>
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
        <h2 class="footer-h">
          Services
        </h2>
        <?php build4u_render_footer_menu( 'footer-services' ); ?></nav>
      <nav aria-label="Company (footer)">
        <h2 class="footer-h">
          Company
        </h2>
        <?php build4u_render_footer_menu( 'footer-company' ); ?></nav>
      <nav aria-label="Resources (footer)">
        <h2 class="footer-h">
          Resources
        </h2>
        <?php build4u_render_footer_menu( 'footer-resources' ); ?></nav>
      <div class="footer-news">
        <h2 class="footer-h">
          Newsletter
        </h2>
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
<div class="mobile-bar" role="region" aria-label="Quick contact">
  <a class="mb-call" href="tel:+917007607191"><svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"></path></svg> Call</a><a class="mb-wa" href="https://wa.me/917007607191?text=Hello%2C%20I&#x27;d%20like%20to%20discuss%20digital%20services%20for%20my%20business." target="_blank" rel="noopener noreferrer">WhatsApp</a><button type="button" class="btn btn-primary mb-cta">Free consultation</button>
</div>
<div class="preloader" role="status" aria-label="Loading Build4U">
  <svg class="pre-mark" viewBox="0 0 64 64" aria-hidden="true"><path pathLength="100" d="M32 8 L56 20 L32 32 L8 20 Z"></path><path pathLength="100" d="M8 32 L32 44 L56 32"></path><path pathLength="100" d="M8 44 L32 56 L56 44"></path></svg>
  <div class="pre-word">
    Build4U
  </div>
  <div class="pre-bar" aria-hidden="true">
    <span></span>
  </div>
</div>
<div class="scroll-progress" aria-hidden="true">
</div>
<button type="button" class="to-top" aria-label="Back to top"><svg viewBox="0 0 48 48" aria-hidden="true"><circle class="ring-bg" cx="24" cy="24" r="20"></circle><circle class="ring-fg" cx="24" cy="24" r="20"></circle></svg><span class="to-top-ico"><svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></span></button><button type="button" class="circle-scroller" aria-label="Chat with Build4U on WhatsApp" tabindex="-1"><svg class="ring" viewBox="0 0 140 140" aria-hidden="true"><defs><path id="ringPath" d="M70,70 m-54,0 a54,54 0 1,1 108,0 a54,54 0 1,1 -108,0"></path></defs><g class="spin"><text><textPath href="#ringPath" textLength="338" lengthAdjust="spacing">BUILD4U WILL HELP YOU • GROW FASTER •</textPath></text></g></svg><span class="circle-core"><svg class="icon " width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M7 17 17 7M9 7h8v8"></path></svg></span></button>
<div class="modal-bg" role="dialog" aria-modal="true" aria-labelledby="contact-title" aria-hidden="true">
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
      <button type="submit" class="btn btn-primary btn-block">Start live WhatsApp chat <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></button>
    </form>
  </div>
</div>
</div>

  
<?php
echo build4u_compact( ob_get_clean() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
endif;

wp_footer();
?>
</body>
</html>

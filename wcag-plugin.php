<?php
/*
Plugin Name: WCAG Accessibility Tools
Description: Plugin poprawiający dostępność strony.
Version: 1.0
Author: Maciej Bajraszewski
*/

if (!defined('ABSPATH')) exit;

add_action('admin_menu', 'wcag_admin_menu');
function wcag_admin_menu() {
    add_options_page(
        'Ustawienia WCAG Tools', 
        'WCAG Tools',            
        'manage_options',        
        'wcag-tools-settings',   
        'wcag_settings_page_html'
    );
}

add_action('admin_init', 'wcag_register_settings');
function wcag_register_settings() {
    register_setting('wcag_settings_group', 'wcag_enable_panel', array('default' => '1'));
    register_setting('wcag_settings_group', 'wcag_enable_contrast', array('default' => '1'));
    register_setting('wcag_settings_group', 'wcag_enable_colorblind', array('default' => '1'));
    register_setting('wcag_settings_group', 'wcag_enable_dyslexia', array('default' => '1'));
    register_setting('wcag_settings_group', 'wcag_enable_night', array('default' => '1'));
    register_setting('wcag_settings_group', 'wcag_enable_font', array('default' => '1'));
}

function wcag_settings_page_html() {
    if (!current_user_can('manage_options')) return;
    ?>
    <div class="wrap">
        <h1>Ustawienia WCAG Accessibility Tools</h1>
        <hr>
        <form action="options.php" method="post">
            <?php
            settings_fields('wcag_settings_group');
            do_settings_sections('wcag_settings_group');
            ?>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row">Główne ustawienia</th>
                    <td>
                        <fieldset>
                            <label>
                                <input type="checkbox" name="wcag_enable_panel" value="1" <?php checked(get_option('wcag_enable_panel'), '1'); ?> />
                                Włącz widoczność panelu dostępności na stronie głównej
                            </label>
                        </fieldset>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Aktywne moduły w panelu</th>
                    <td>
                        <fieldset>
                            <label style="display:block; margin-bottom: 8px;">
                                <input type="checkbox" name="wcag_enable_contrast" value="1" <?php checked(get_option('wcag_enable_contrast'), '1'); ?> />
                                Tryb wysokiego kontrastu
                            </label>
                            <label style="display:block; margin-bottom: 8px;">
                                <input type="checkbox" name="wcag_enable_colorblind" value="1" <?php checked(get_option('wcag_enable_colorblind'), '1'); ?> />
                                Filtr daltonizmu
                            </label>
                            <label style="display:block; margin-bottom: 8px;">
                                <input type="checkbox" name="wcag_enable_dyslexia" value="1" <?php checked(get_option('wcag_enable_dyslexia'), '1'); ?> />
                                Czcionka dla dyslektyków (Lexend)
                            </label>
                            <label style="display:block; margin-bottom: 8px;">
                                <input type="checkbox" name="wcag_enable_night" value="1" <?php checked(get_option('wcag_enable_night'), '1'); ?> />
                                Tryb nocny
                            </label>
                            <label style="display:block; margin-bottom: 8px;">
                                <input type="checkbox" name="wcag_enable_font" value="1" <?php checked(get_option('wcag_enable_font'), '1'); ?> />
                                Skalowanie wielkości strony (A- / A / A+)
                            </label>
                        </fieldset>
                    </td>
                </tr>
            </table>
            <?php submit_button('Zapisz ustawienia');?>
        </form>
    </div>
    <?php
}

add_action('wp_footer', 'wcag_panel');
function wcag_panel() {
    if (get_option('wcag_enable_panel', '1') !== '1') return;
    ?>
    <div id="wcag-panel" role="region" aria-label="Narzędzia dostępności">
      <div id="wcag-panel-title">Dostępność</div>
      
      <?php if (get_option('wcag_enable_contrast', '1') === '1') : ?>
        <button id="btn-contrast" onclick="wcagToggle('high-contrast','btn-contrast')" aria-pressed="false">⬛ Kontrast</button>
      <?php endif; ?>

      <?php if (get_option('wcag_enable_colorblind', '1') === '1') : ?>
        <button id="btn-colorblind" onclick="wcagToggle('colorblind','btn-colorblind')" aria-pressed="false">👁 Daltonizm</button>
      <?php endif; ?>

      <?php if (get_option('wcag_enable_dyslexia', '1') === '1') : ?>
        <button id="btn-dyslexia" onclick="wcagToggle('dyslexia','btn-dyslexia')" aria-pressed="false">📖 Dysleksja</button>
      <?php endif; ?>

      <?php if (get_option('wcag_enable_night', '1') === '1') : ?>
        <button id="btn-night" onclick="wcagToggle('night-mode','btn-night')" aria-pressed="false">🌙 Tryb nocny</button>
      <?php endif; ?>

      <?php if (get_option('wcag_enable_font', '1') === '1') : ?>
        <div id="wcag-font-row">
          <button onclick="wcagFont(-5)" aria-label="Zmniejsz stronę">A−</button>
          <button onclick="wcagFont(0)"  aria-label="Resetuj rozmiar">A</button>
          <button onclick="wcagFont(+5)" aria-label="Zwiększ stronę">A+</button>
        </div>
      <?php endif; ?>
    </div>
    <?php
}

add_action('wp_head', 'wcag_style');
function wcag_style() {
    if (get_option('wcag_enable_panel', '1') !== '1') return;
    ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;700&display=swap" rel="stylesheet">
    <style>
    #wcag-panel {
      position: fixed;
      right: 16px;
      bottom: 16px;
      z-index: 999999;
      width: 170px;
      background: #ffffff;
      border: 2px solid #555;
      border-radius: 8px;
      padding: 10px 10px 8px;
      box-shadow: 0 4px 16px rgba(0,0,0,.25);
      isolation: isolate;
      color: #111 !important;
    }
    #wcag-panel-title {
      font-size: 0.7em;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.06em;
      color: #444 !important;
      margin-bottom: 6px;
      font-family: Arial, sans-serif !important;
    }
    #wcag-panel button {
      all: unset;
      display: block;
      width: 100%;
      box-sizing: border-box;
      margin: 3px 0;
      padding: 6px 8px;
      cursor: pointer;
      font-size: 0.85em;
      font-family: Arial, sans-serif !important;
      color: #111 !important;
      background: #f0f0f0 !important;
      border: 1px solid #aaa !important;
      border-radius: 4px;
      text-align: left;
      line-height: 1.3;
    }
    #wcag-panel button:hover { background: #ddd !important; }
    #wcag-panel button:focus { outline: 3px solid #005fcc !important; outline-offset: 2px; }
    #wcag-panel button[aria-pressed="true"] { background: #005fcc !important; color: #fff !important; border-color: #003d99 !important; }
    #wcag-font-row { display: flex; gap: 4px; margin-top: 2px; }
    #wcag-font-row button { flex: 1; text-align: center !important; padding: 5px 2px !important; font-weight: 700; }

    .skip-link { position: absolute; top: -40px; left: 0; background: #000; color: #fff; padding: 8px 12px; z-index: 9999999; font-size: 1em; }
    .skip-link:focus { top: 0; }

    body.high-contrast, body.high-contrast * { background-color: #000 !important; color: #ff0 !important; border-color: #ff0 !important; }
    body.high-contrast a { color: #0ff !important; }
    body.high-contrast img { filter: contrast(1.3) grayscale(0.5); }
    body.high-contrast #wcag-panel, body.high-contrast #wcag-panel * { background-color: #111 !important; color: #fff !important; border-color: #888 !important; }
    body.high-contrast #wcag-panel button[aria-pressed="true"] { background: #005fcc !important; color: #fff !important; }

    #wcag-colorblind-wrap { display: contents; }
    body.colorblind { filter: url('#wcag-cb-filter'); }
    body.colorblind img { filter: contrast(1.2) saturate(0.4); }

    body.dyslexia, body.dyslexia p, body.dyslexia li, body.dyslexia td, body.dyslexia h1, body.dyslexia h2, body.dyslexia h3, body.dyslexia h4, body.dyslexia span, body.dyslexia div:not(#wcag-panel):not(#wcag-panel *) {
      font-family: 'Lexend', 'OpenDyslexic', Arial, sans-serif !important;
      letter-spacing: 0.1em !important;
      word-spacing: 0.25em !important;
      line-height: 1.85 !important;
    }
    body.dyslexia p, body.dyslexia li { max-width: 72ch; }

    body.night-mode { background: #121212 !important; color: #e0e0e0 !important; }
    body.night-mode *:not(#wcag-panel):not(#wcag-panel *) { background-color: inherit; color: inherit; }
    body.night-mode a { color: #90caf9 !important; }
    body.night-mode img { filter: brightness(0.82) saturate(0.85); }
    body.night-mode input, body.night-mode textarea, body.night-mode select { background: #1e1e1e !important; color: #e0e0e0 !important; border-color: #555 !important; }
    </style>

    <svg xmlns="http://www.w3.org/2000/svg" style="position:absolute;width:0;height:0;overflow:hidden" aria-hidden="true" focusable="false">
      <defs>
        <filter id="wcag-cb-filter" color-interpolation-filters="linearRGB">
          <feColorMatrix type="matrix" values="
            0.625, 0.375, 0,     0, 0
            0.700, 0.300, 0,     0, 0
            0,     0.300, 0.700, 0, 0
            0,     0,     0,     1, 0"/>
        </filter>
      </defs>
    </svg>
    <?php
}

add_action('wp_footer', 'wcag_scripts');
function wcag_scripts() {
    if (get_option('wcag_enable_panel', '1') !== '1') return;
    ?>
    <script>
    (function () {
      'use strict';
      var size = 100;
      function wcagToggle(cssClass, btnId) {
        var body   = document.body;
        var btn    = document.getElementById(btnId);
        if (!btn) return;
        var active = body.classList.toggle(cssClass);
        btn.setAttribute('aria-pressed', active ? 'true' : 'false');
        try { localStorage.setItem('wcag_' + cssClass, active ? '1' : '0'); } catch (e) {}
      }

      function wcagFont(delta) {
        var body = document.body;
        if (delta === 0) {
          size = 100;
        } else {
          size = Math.min(130, Math.max(90, size + delta));
        }
        
        var styleEl = document.getElementById('wcag-dynamic-font-style');
        if (!styleEl) {
          styleEl = document.createElement('style');
          styleEl.id = 'wcag-dynamic-font-style';
          document.head.appendChild(styleEl);
        }
        
        if (delta === 0) {
          styleEl.innerHTML = '';
          body.style.removeProperty('zoom');
        } else {
          var scale = size / 100;
          styleEl.innerHTML = 
            'body { zoom: ' + scale + '; -moz-transform: scale(' + scale + '); -moz-transform-origin: top center; }' +
            '#wcag-panel { zoom: ' + (1 / scale) + ' !important; -moz-transform: scale(' + (1 / scale) + ') !important; }';
        }
        try { localStorage.setItem('wcag_fontSize', size); } catch (e) {}
      }

      function restoreSettings() {
        var modes = ['high-contrast', 'colorblind', 'dyslexia', 'night-mode'];
        var btnMap = {'high-contrast': 'btn-contrast', 'colorblind': 'btn-colorblind', 'dyslexia': 'btn-dyslexia', 'night-mode': 'btn-night'};
        
        modes.forEach(function (cls) {
          try {
            if (localStorage.getItem('wcag_' + cls) === '1') {
              var btn = document.getElementById(btnMap[cls]);
              if (btn) {
                document.body.classList.add(cls);
                btn.setAttribute('aria-pressed', 'true');
              }
            }
          } catch (e) {}
        });

        try {
          var saved = parseInt(localStorage.getItem('wcag_fontSize'), 10);
          if (saved && saved !== 100) {
            size = saved;
            var tempSize = size;
            wcagFont(0); 
            size = tempSize;
            wcagFont(size - 100); 
          }
        } catch (e) {}
      }

      window.wcagToggle = wcagToggle;
      window.wcagFont   = wcagFont;

      if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', restoreSettings);
      } else {
        restoreSettings();
      }
    })();
    </script>
    <?php
}

add_action('wp_body_open', 'wcag_skip');
function wcag_skip() {
    echo '<a href="#main" class="skip-link">Przejdź do treści</a>';
}

add_filter('the_content', 'wcag_add_alt');
function wcag_add_alt($content) {
    $content = preg_replace('/<img(?![^>]*alt=)/i', '<img alt="image" ', $content);
    $content = preg_replace('/alt=""/i', 'alt="image"', $content);
    return $content;
}

add_action('wp_footer', 'wcag_checker');
function wcag_checker() {
    ?>
    <script>
    window.addEventListener('load', function () {
      var images = document.querySelectorAll('img:not([alt])');
      var h1     = document.querySelectorAll('h1');
      if (images.length > 0) console.warn('WCAG: obrazy bez atrybutu alt:', images.length);
      if (h1.length === 0)   console.warn('WCAG: brak nagłówka H1 na stronie');
    });
    </script>
    <?php
}

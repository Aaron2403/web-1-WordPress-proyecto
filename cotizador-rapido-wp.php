<?php
/**
 * Plugin Name: Cotizador Rápido WP + WhatsApp
 * Description: Widget interactivo de estimación de servicio con envío directo a WhatsApp mediante el shortcode [cotizador_rapido].
 * Version: 1.0.0
 * Author: Aaron Arvelo
 */

if (!defined('ABSPATH')) {
    exit; // Bloqueo de acceso directo por seguridad
}

function crwp_render_cotizador($atts) {
    $atts = shortcode_atts([
        'telefono' => '17875550199', // Reemplazar con el número del cliente
        'titulo'   => 'Calcula tu estimado en 15 segundos',
    ], $atts, 'cotizador_rapido');

    $telefono = preg_replace('/[^0-9]/', '', $atts['telefono']);
    $titulo   = esc_html($atts['titulo']);

    ob_start();
    ?>
    <div class="crwp-box" data-phone="<?php echo esc_attr($telefono); ?>">
        <h3 class="crwp-title"><?php echo $titulo; ?></h3>
        
        <label class="crwp-label">1. Selecciona el servicio:</label>
        <select class="crwp-service">
            <option value="250" data-name="Sitio Web Informativo">Sitio Web Informativo ($250)</option>
            <option value="450" data-name="Landing Page de Captación">Landing Page de Captación ($450)</option>
            <option value="750" data-name="Tienda Online / Catálogo">Tienda Online / Catálogo ($750)</option>
        </select>

        <label class="crwp-label">2. Urgencia de entrega:</label>
        <select class="crwp-urgency">
            <option value="1" data-label="Estándar (7-10 días)">Estándar (7-10 días)</option>
            <option value="1.25" data-label="Prioritaria (72 horas +25%)">Prioritaria (72 horas +25%)</option>
        </select>

        <label class="crwp-check">
            <input type="checkbox" class="crwp-seo" value="100"> Incluir optimización SEO local (+$100)
        </label>

        <div class="crwp-result">
            Inversión estimada: <strong class="crwp-total">$250 USD</strong>
        </div>

        <button type="button" class="crwp-btn">Solicitar propuesta por WhatsApp</button>
    </div>

    <style>
        .crwp-box { max-width: 440px; padding: 22px; border: 1px solid #e2e8f0; border-radius: 12px; background: #ffffff; font-family: system-ui, -apple-system, sans-serif; box-shadow: 0 4px 14px rgba(0,0,0,0.06); }
        .crwp-title { margin: 0 0 14px; font-size: 1.2rem; color: #0f172a; }
        .crwp-label { display: block; margin: 10px 0 5px; font-size: 0.9rem; font-weight: 600; color: #334155; }
        .crwp-box select { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.95rem; background: #f8fafc; }
        .crwp-check { display: flex; align-items: center; gap: 8px; margin: 14px 0; font-size: 0.9rem; color: #334155; cursor: pointer; }
        .crwp-result { padding: 12px; background: #f1f5f9; border-radius: 8px; text-align: center; font-size: 1rem; color: #0f172a; margin-bottom: 14px; }
        .crwp-total { font-size: 1.3rem; color: #16a34a; }
        .crwp-btn { width: 100%; padding: 12px; border: none; border-radius: 8px; background: #16a34a; color: #fff; font-weight: 700; font-size: 0.95rem; cursor: pointer; transition: background 0.2s; }
        .crwp-btn:hover { background: #15803d; }
    </style>

    <script>
        (function() {
            document.querySelectorAll('.crwp-box').forEach(function(box) {
                if (box.dataset.bound) return;
                box.dataset.bound = '1';

                const service = box.querySelector('.crwp-service');
                const urgency = box.querySelector('.crwp-urgency');
                const seo     = box.querySelector('.crwp-seo');
                const totalEl = box.querySelector('.crwp-total');
                const btn     = box.querySelector('.crwp-btn');

                function calculate() {
                    const base = parseFloat(service.value) || 0;
                    const mult = parseFloat(urgency.value) || 1;
                    const extra = seo.checked ? parseFloat(seo.value) : 0;
                    const total = Math.round((base * mult) + extra);
                    totalEl.textContent = '$' + total + ' USD';
                    return total;
                }

                [service, urgency, seo].forEach(el => el.addEventListener('change', calculate));

                btn.addEventListener('click', function() {
                    const total = calculate();
                    const srvName = service.options[service.selectedIndex].dataset.name;
                    const urgName = urgency.options[urgency.selectedIndex].dataset.label;
                    const seoTxt  = seo.checked ? 'Sí' : 'No';
                    const phone   = box.dataset.phone;

                    const msg = `Hola, vengo de la web. Me interesa cotizar:\n• Servicio: ${srvName}\n• Entrega: ${urgName}\n• SEO Local: ${seoTxt}\n• Estimado calculado: $${total} USD`;
                    window.open(`https://wa.me/${phone}?text=${encodeURIComponent(msg)}`, '_blank');
                });
            });
        })();
    </script>
    <?php
    return ob_get_clean();
}
add_shortcode('cotizador_rapido', 'crwp_render_cotizador');

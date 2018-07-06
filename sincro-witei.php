<?php
/*

Plugin Name: Sincronizador de Witei para Wordpress
Plugin URI: http://camaleon-si.com/
Description: Sincroniza los inmuebles de Witei con la plataforma web
Version: 1.0
Author: José Enrique Labordeta
Author URI: https://es.linkedin.com/in/enriquelabordeta
License: GPLv2
License URL: http://www.gnu.org/licenses/gpl-2.0.html

*/


add_action('admin_menu', 'sincro_witei_create_admin_menu');

function sincro_witei_create_admin_menu()
{

    add_menu_page('Sincronizar con Witei', 'Sincronizar con Witei', 'manage_options', 'sincro-witei', 'sincro_witei_create_admin_menu_function', 'dashicons-controls-repeat');

}

function sincro_witei_create_admin_menu_function()
{

    echo '<style>
.sincro-witei{
    background: #0073aa;
    color: white;
    padding: 20px;
    border-radius: 5px;
    float: left;
}

.buttons{
    float:left;
}

</style>

<div class="plugin-content">
    
    <h1>Sincronización con Witei</h1>
    
    <div class="buttons">
        <a class="sincro-witei" href="/wp-content/plugins/sincro-witei/init_sincro_witei.php" target="_blank">Sincronizar ahora</a>
    </div>
</div>';
}
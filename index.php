<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Version metadata for the repository_pluginname plugin.
 *
 * @package   repository_pluginname
 * @copyright 2025, author_fullname <author_link>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once('../../config.php');
require_login();

$context = context_system::instance();
$userid = $USER->id;
$is_teacher = has_capability('moodle/course:update', $context);

// Filtrar por módulo.
$modulo = optional_param('modulo', 1, PARAM_INT);

// Mockup de recursos y actividades (debería venir de la base de datos).
$recursos = [
	['id' => 1, 'modulo' => 1, 'nombre' => 'Tema 1: Marco teórico - texto', 'tipo' => 'texto', 'categoria' => 'Textual'],
	['id' => 2, 'modulo' => 1, 'nombre' => 'Tema 1: Marco teórico - video', 'tipo' => 'video', 'categoria' => 'Visual'],
	['id' => 3, 'modulo' => 1, 'nombre' => 'Tema 1: Marco teórico - audio', 'tipo' => 'audio', 'categoria' => 'Auditivo'],
	['id' => 4, 'modulo' => 1, 'nombre' => 'Tema 2: Marco teórico - texto', 'tipo' => 'texto', 'categoria' => 'Kinestesico'],
	['id' => 5, 'modulo' => 1, 'nombre' => 'Tema 2: Marco teórico - video', 'tipo' => 'video', 'categoria' => 'Textual'],
	['id' => 6, 'modulo' => 1, 'nombre' => 'Tema 2: Marco teórico - audio', 'tipo' => 'audio', 'categoria' => 'Textual'],
];

$actividades = [
	['id' => 1, 'modulo' => 1, 'nombre' => 'Taller práctico 1', 'nivel' => 'Basico'],
	['id' => 2, 'modulo' => 1, 'nombre' => 'Ejercicio práctico 1', 'nivel' => 'Intermedio'],
	['id' => 3, 'modulo' => 1, 'nombre' => 'Prueba práctica 1', 'nivel' => 'Avanzado'],
];

// Filtrar recursos y actividades por módulo.
$recursos_modulo = array_filter($recursos, function($r) use ($modulo) {
	return $r['modulo'] == $modulo;
});
$actividades_modulo = array_filter($actividades, function($a) use ($modulo) {
	return $a['modulo'] == $modulo;
});


// Renderizado básico.
$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/actividades/index.php'));
$PAGE->set_title('Categorizador de Recursos y Actividades');
$PAGE->set_heading('Categorizador de Recursos y Actividades');

echo $OUTPUT->header();

// Selector de módulo.
echo html_writer::start_tag('form', ['method' => 'get', 'class' => 'modulo-selector']);
echo html_writer::label('Módulo', 'modulo');
echo html_writer::select([1 => 'Módulo 1'], 'modulo', $modulo);
echo html_writer::end_tag('form');

// Íconos para recursos y actividades
function get_icon($tipo) {
	switch ($tipo) {
		case 'texto':
			return '<img src="https://img.icons8.com/color/24/000000/pdf.png" alt="PDF" style="vertical-align:middle;">';
		case 'video':
			return '<img src="https://img.icons8.com/color/24/000000/video.png" alt="Video" style="vertical-align:middle;">';
		case 'audio':
			return '<img src="https://img.icons8.com/color/24/000000/audio.png" alt="Audio" style="vertical-align:middle;">';
		default:
			return '';
	}
}

function get_activity_icon($id) {
	// Simple alternancia para ejemplo
	$icons = [
		1 => '<img src="https://img.icons8.com/color/24/000000/pdf.png" alt="PDF" style="vertical-align:middle;">',
		2 => '<img src="https://img.icons8.com/color/24/000000/video.png" alt="Video" style="vertical-align:middle;">',
		3 => '<img src="https://img.icons8.com/color/24/000000/audio.png" alt="Audio" style="vertical-align:middle;">',
	];
	return $icons[$id] ?? '';
}

// Vista para profesor.
if ($is_teacher) {
	echo html_writer::tag('h3', 'Resources');
	echo html_writer::start_tag('ul', ['class' => 'resource-list']);
	foreach ($recursos_modulo as $recurso) {
		echo html_writer::start_tag('li', ['style' => 'margin-bottom:10px;']);
		echo get_icon($recurso['tipo']) . ' ' . html_writer::span($recurso['nombre']);
		echo html_writer::select([
			'Textual' => 'Textual',
			'Visual' => 'Visual',
			'Auditivo' => 'Auditivo',
			'Kinestesico' => 'Kinestesico'
		], 'categoria_'.$recurso['id'], $recurso['categoria'], null, ['style' => 'margin-left:10px;']);
		echo html_writer::end_tag('li');
	}
	echo html_writer::end_tag('ul');

	echo html_writer::tag('h3', 'Activities');
	echo html_writer::start_tag('ul', ['class' => 'activity-list']);
	foreach ($actividades_modulo as $actividad) {
		echo html_writer::start_tag('li', ['style' => 'margin-bottom:10px;']);
		echo get_activity_icon($actividad['id']) . ' ' . html_writer::span($actividad['nombre']);
		echo html_writer::select([
			'Basico' => 'Basico',
			'Intermedio' => 'Intermedio',
			'Avanzado' => 'Avanzado'
		], 'nivel_'.$actividad['id'], $actividad['nivel'], null, ['style' => 'margin-left:10px;']);
		echo html_writer::end_tag('li');
	}
	echo html_writer::end_tag('ul');
} else {
	// Vista para estudiante.
	echo html_writer::tag('h3', 'Resources');
	echo html_writer::start_tag('ul', ['class' => 'resource-list']);
	foreach ($recursos_modulo as $recurso) {
		echo html_writer::start_tag('li', ['style' => 'margin-bottom:10px;']);
		echo get_icon($recurso['tipo']) . ' ' . html_writer::span($recurso['nombre']) . ' '; 
		echo html_writer::span($recurso['categoria'], 'recommended', ['style' => 'margin-left:10px;']);
		echo html_writer::end_tag('li');
	}
	echo html_writer::end_tag('ul');

	echo html_writer::tag('h3', 'Activities');
	echo html_writer::start_tag('ul', ['class' => 'activity-list']);
	foreach ($actividades_modulo as $actividad) {
		echo html_writer::start_tag('li', ['style' => 'margin-bottom:10px;']);
		echo get_activity_icon($actividad['id']) . ' ' . html_writer::span($actividad['nombre']) . ' ';
		echo html_writer::span($actividad['nivel'], 'recommended', ['style' => 'margin-left:10px;']);
		echo html_writer::end_tag('li');
	}
	echo html_writer::end_tag('ul');
}

// Estilos básicos para mockup visual
echo '<style>
.resource-list, .activity-list { list-style: none; padding-left: 0; }
.resource-list li, .activity-list li { display: flex; align-items: center; }
.recommended { color: #0073aa; font-style: italic; margin-left: 10px; }
.modulo-selector { margin-bottom: 20px; }
</style>';

echo $OUTPUT->footer();


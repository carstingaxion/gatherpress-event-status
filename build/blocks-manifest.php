<?php
// This file is generated. Do not modify it manually.
return array(
	'build' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'gatherpress/event-status',
		'version' => '0.1.0',
		'title' => 'GatherPress Event Status',
		'category' => 'gatherpress',
		'icon' => 'update',
		'description' => 'Display the current event status for GatherPress events with Schema.org compliant status types.',
		'example' => array(
			
		),
		'attributes' => array(
			'hideIfScheduled' => array(
				'type' => 'boolean',
				'default' => true
			)
		),
		'supports' => array(
			'html' => false,
			'align' => true,
			'color' => array(
				'background' => true,
				'text' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true
			),
			'spacing' => array(
				'margin' => true,
				'padding' => true
			),
			'interactivity' => array(
				'clientNavigation' => true
			)
		),
		'usesContext' => array(
			'postId',
			'postType'
		),
		'textdomain' => 'gatherpress-event-status',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	)
);

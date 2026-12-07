<?php
/**
 * Stałe przekierowania 301 dla zmienionych adresów.
 *
 * @package Inwenta
 */

add_action( 'template_redirect', function () {
	// Stary adres (bez ukośników na końcach) => slug artykułu w /strefa-wiedzy/.
	$gin = 'poradnie-specjalistyczne/ginekologia/';
	$akt = 'aktualnosci/';

	$articles = array(
		$gin . 'infekcje-intymne-u-kobiet',
		$gin . 'grzybica-pochwy-co-ja-wywoluje-i-jak-ja-leczyc',
		$gin . 'endometrioza-badanie-diagnostyka-i-leczenie',
		$gin . 'leczenie-nadzerki-szyjki-macicy-poradnik-dla-pacjentek',
		$gin . 'implant-antykoncepcyjny-jak-dziala-i-czy-jest-skuteczny',
		$gin . 'wkladka-domaciczna-dzialanie-rodzaje-i-skutecznosc',
		$gin . 'czym-sa-klykciny-konczyste-przyczyny-objawy-i-leczenie',
		$gin . 'ocena-droznosci-jajowodow-usg',
		$akt . 'dentysta-skierniewice',
		$akt . 'jak-dentysta-wyrywa-zeba-chirurgia-stomatologiczna-w-praktyce',
		$akt . 'implanty',
		$akt . 'endodoncja',
		$akt . 'ortodoncja-skierniewice-dla-duzych-i-malych',
		$akt . 'wybielanie-skierniewice',
		$akt . 'leczenie-kanalowe-pod-mikrokopem',
		$akt . 'wizyta-u-dentysty-jak-sie-przygotowac-oto-4-wskazowki',
		$akt . 'sedacja-wziewna-w-skierniewicach-innowacyjna-metoda-zwalczania-leku',
		$akt . 'dentysta-bez-bolu',
	);

	$path = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH ), '/' );
	if ( ! in_array( $path, $articles, true ) ) {
		return;
	}

	// Poprawiona literówka w slugu.
	$slug   = str_replace( 'mikrokopem', 'mikroskopem', basename( $path ) );
	$target = trailingslashit( get_option( 'home' ) ) . 'strefa-wiedzy/' . $slug . '/';
	$query  = wp_parse_url( $_SERVER['REQUEST_URI'], PHP_URL_QUERY );

	wp_safe_redirect( $query ? $target . '?' . $query : $target, 301 );
	exit;
}, 0 );

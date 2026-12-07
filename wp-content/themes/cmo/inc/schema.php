<?php
/**
 * Dane strukturalne schema.org - rozszerzenie grafu generowanego przez Yoast SEO.
 *
 * Zasada: blok bez danych jest pomijany.
 *
 * @package Inwenta
 */

/** ID placówki głównej (CPT poz), z której pochodzą adres i telefon organizacji. */
const CMO_SCHEMA_MAIN_LOCATION_ID = 128;
const CMO_SCHEMA_EMAIL            = 'rejestracja@centrumogrodowa.pl';

/**
 * Pole ACF "Specjalizacja medyczna" dla poradni.
 * Klucze to wartości z https://schema.org/MedicalSpecialty
 */
function cmo_schema_register_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'      => 'group_cmo_schema_specialist',
			'title'    => 'Dane strukturalne (SEO)',
			'position' => 'side',
			'location' => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'specialist',
					),
				),
			),
			'fields'   => array(
				array(
					'key'          => 'field_cmo_medical_specialty',
					'label'        => 'Specjalizacja medyczna',
					'name'         => 'medical_specialty',
					'type'         => 'checkbox',
					'instructions' => 'Używane w danych strukturalnych schema.org. Można zaznaczyć kilka.',
					'choices'      => array(
						'Cardiovascular'  => 'Kardiologia / naczynia',
						'Dentistry'       => 'Stomatologia',
						'Dermatology'     => 'Dermatologia',
						'Endocrine'       => 'Endokrynologia',
						'Gynecologic'     => 'Ginekologia',
						'Obstetric'       => 'Położnictwo',
						'Musculoskeletal' => 'Ortopedia / układ ruchu',
						'Neurologic'      => 'Neurologia',
						'Oncologic'       => 'Onkologia',
						'Optometric'      => 'Optometria / wzrok',
						'Otolaryngologic' => 'Otolaryngologia',
						'Pediatric'       => 'Pediatria',
						'Psychiatric'     => 'Psychiatria',
						'Rheumatologic'   => 'Reumatologia',
						'Surgical'        => 'Chirurgia',
						'Urologic'        => 'Urologia',
					),
					'return_format' => 'value',
				),
			),
		)
	);
}
add_action( 'acf/init', 'cmo_schema_register_fields' );

/** HTML z pól ACF -> czysty tekst. */
function cmo_schema_text( $html ) {
	$html = preg_replace( '#<br\s*/?>|</(p|li|h[1-6]|div)>#i', ' ', (string) $html );
	$text = html_entity_decode( wp_strip_all_tags( strip_shortcodes( $html ) ), ENT_QUOTES, 'UTF-8' );

	return trim( preg_replace( '/[\s\x{00A0}]+/u', ' ', $text ) );
}

/** Numer telefonu w formacie +48XXXXXXXXX lub null. */
function cmo_schema_phone( $location_id ) {
	foreach ( (array) get_field( 'telefony', $location_id ) as $row ) {
		// Pole "typ" zwraca tablicę value/label.
		$type = isset( $row['typ']['value'] ) ? $row['typ']['value'] : ( isset( $row['typ'] ) ? $row['typ'] : '' );
		if ( 'tel' !== $type || empty( $row['numer'] ) ) {
			continue;
		}
		$digits = preg_replace( '/\D/', '', $row['numer'] );
		if ( 9 === strlen( $digits ) ) {
			return '+48' . $digits;
		}
	}

	return null;
}

/** Rozbija pole "adres" (np. "ul. Ogrodowa 21/23, <br>96-100 Skierniewice"). */
function cmo_schema_address( $location_id ) {
	$text  = cmo_schema_text( get_field( 'adres', $location_id ) );
	$parts = array_values( array_filter( array_map( 'trim', explode( ',', $text ) ) ) );
	if ( ! $parts ) {
		return null;
	}

	$address = array( '@type' => 'PostalAddress' );

	if ( count( $parts ) > 1 ) {
		$city = array_pop( $parts );
		if ( preg_match( '/^(\d{2}-\d{3})\s+(.+)$/u', $city, $m ) ) {
			$address['postalCode'] = $m[1];
			$city                  = $m[2];
		}
		$address['addressLocality'] = $city;
	}

	$address['streetAddress']  = implode( ', ', $parts );
	$address['addressCountry'] = 'PL';

	return $address;
}

/**
 * Zamienia tekst ceny na właściwości Offer.
 * Obsługuje "280zł", "od 450zł", "220 - 250 zł". Inne zapisy zostają bez ceny.
 */
function cmo_schema_price( $text ) {
	$text   = mb_strtolower( cmo_schema_text( $text ) );
	$number = '(\d{1,3}(?: \d{3})+|\d+)(?:[,.](\d{2}))?';

	if ( ! preg_match( "/^(od )?{$number}(?: ?[-–—] ?{$number})? ?(?:zł|pln)$/u", $text, $m ) ) {
		return array();
	}

	$to_float = function ( $int, $dec ) {
		return (float) ( str_replace( ' ', '', $int ) . '.' . ( $dec ? $dec : '0' ) );
	};
	$min      = $to_float( $m[2], isset( $m[3] ) ? $m[3] : '' );
	$spec     = array(
		'@type'         => 'PriceSpecification',
		'priceCurrency' => 'PLN',
	);

	if ( ! empty( $m[4] ) ) {
		$spec['minPrice'] = $min;
		$spec['maxPrice'] = $to_float( $m[4], isset( $m[5] ) ? $m[5] : '' );
	} elseif ( ! empty( $m[1] ) ) {
		$spec['minPrice'] = $min;
	} else {
		return array(
			'price'         => $min,
			'priceCurrency' => 'PLN',
		);
	}

	return array( 'priceSpecification' => $spec );
}

function cmo_schema_offer_catalog( $post_id ) {
	$offers = array();

	foreach ( (array) get_field( 'cennik', $post_id ) as $block ) {
		if ( empty( $block['pozycje_cennika'] ) ) {
			continue;
		}
		foreach ( $block['pozycje_cennika'] as $item ) {
			$name = cmo_schema_text( $item['produkt'] );
			if ( '' === $name ) {
				continue;
			}
			$offer = array(
				'@type'       => 'Offer',
				'itemOffered' => array(
					'@type' => 'Service',
					'name'  => $name,
				),
			) + cmo_schema_price( $item['cena'] );

			$notes = cmo_schema_text( isset( $item['uwagi'] ) ? $item['uwagi'] : '' );
			if ( $notes ) {
				$offer['description'] = $notes;
			}
			$offers[] = $offer;
		}
	}

	if ( ! $offers ) {
		return null;
	}

	return array(
		'@type'           => 'OfferCatalog',
		'name'            => __( 'Cennik usług', 'cmo' ),
		'itemListElement' => $offers,
	);
}

/** Podstawowe dane osoby (CPT team). To samo @id na profilu, poradni i liście zespołu. */
function cmo_schema_person( $doctor ) {
	$url    = get_permalink( $doctor );
	$person = array(
		'@type' => 'Person',
		'@id'   => $url . '#person',
		'name'  => cmo_schema_text( $doctor->post_title ),
		'url'   => $url,
	);

	$prefix = cmo_schema_text( get_field( 'tytul_naukowy', $doctor->ID ) );
	if ( $prefix ) {
		$person['honorificPrefix'] = $prefix;
	}
	$job = cmo_schema_text( get_field( 'specjalizacja', $doctor->ID ) );
	if ( $job ) {
		$person['jobTitle'] = $job;
	}
	$image = get_the_post_thumbnail_url( $doctor, 'full' );
	if ( $image ) {
		$person['image'] = $image;
	}

	return $person;
}

/** Osoby z listy "lekarze_lista" poradni, kluczowane ID wpisu. */
function cmo_schema_employees( $post_id ) {
	$people = array();

	foreach ( (array) get_field( 'lekarze_lista', $post_id ) as $row ) {
		if ( ! isset( $row['typ'] ) || 'doctor' !== $row['typ'] || empty( $row['lekarz'] ) ) {
			continue;
		}
		$doctor = get_post( $row['lekarz'] );
		if ( ! $doctor || 'publish' !== $doctor->post_status ) {
			continue;
		}

		$people[ $doctor->ID ] = cmo_schema_person( $doctor );
	}

	return $people;
}

/** Placówki z pola "lista_przychodni" (poradnia lub osoba). */
function cmo_schema_places( $post_id ) {
	$places = array();

	foreach ( (array) get_field( 'lista_przychodni', $post_id ) as $row ) {
		if ( empty( $row['przychodnia'] ) ) {
			continue;
		}
		$location = get_post( $row['przychodnia'] );
		if ( ! $location ) {
			continue;
		}
		$places[] = array_filter(
			array(
				'@type'     => 'Place',
				'name'      => cmo_schema_text( $location->post_title ),
				'address'   => cmo_schema_address( $location->ID ),
				'telephone' => cmo_schema_phone( $location->ID ),
			)
		);
	}

	return $places;
}

/** Pełny opis osoby na stronie jej profilu. */
function cmo_schema_profile( $post_id ) {
	$person = cmo_schema_person( get_post( $post_id ) );

	$description = cmo_schema_text( get_post_field( 'post_content', $post_id ) );
	if ( $description ) {
		$person['description'] = wp_trim_words( $description, 80, '…' );
	}

	// Organizacja + poradnie, na których liście lekarzy jest ta osoba.
	$works_for = array( array( '@id' => home_url( '/#organization' ) ) );
	$clinics   = get_posts(
		array(
			'post_type'      => 'specialist',
			'posts_per_page' => -1,
			'post_status'    => 'publish',
		)
	);
	foreach ( $clinics as $clinic ) {
		if ( ! array_key_exists( $post_id, cmo_schema_employees( $clinic->ID ) ) ) {
			continue;
		}
		$url         = get_permalink( $clinic );
		$works_for[] = array(
			'@type' => 'MedicalClinic',
			'@id'   => $url . '#poradnia',
			'name'  => cmo_schema_text( $clinic->post_title ),
			'url'   => $url,
		);
	}
	$person['worksFor'] = $works_for;

	$places = cmo_schema_places( $post_id );
	if ( $places ) {
		$person['workLocation'] = $places;
	}

	return $person;
}

/** Lista osób na stronie zespołu - ten sam zakres, co w templates/template_team.php. */
function cmo_schema_team_list() {
	$people  = array();
	$clinics = get_posts(
		array(
			'post_type'      => 'specialist',
			'posts_per_page' => -1,
			'post_status'    => 'publish',
		)
	);
	foreach ( $clinics as $clinic ) {
		// Operator + pomija powtórzenia (klucz = ID osoby).
		$people += cmo_schema_employees( $clinic->ID );
	}

	$items = array();
	foreach ( array_values( $people ) as $index => $person ) {
		$person['worksFor'] = array( '@id' => home_url( '/#organization' ) );
		$items[]            = array(
			'@type'    => 'ListItem',
			'position' => $index + 1,
			'item'     => $person,
		);
	}

	if ( ! $items ) {
		return null;
	}

	return array(
		'@type'           => 'ItemList',
		'numberOfItems'   => count( $items ),
		'itemListElement' => $items,
	);
}

function cmo_schema_faq( $post_id ) {
	$faq       = get_field( 'faq', $post_id );
	$questions = array();

	foreach ( (array) ( isset( $faq['pytania_i_odpowiedzi'] ) ? $faq['pytania_i_odpowiedzi'] : array() ) as $item ) {
		$question = cmo_schema_text( $item['pytanie'] );
		$answer   = cmo_schema_text( $item['odpowiedz'] );
		if ( $question && $answer ) {
			$questions[] = array(
				'@type'          => 'Question',
				'name'           => $question,
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => $answer,
				),
			);
		}
	}

	return $questions;
}

function cmo_schema_clinic( $post_id ) {
	$url    = get_permalink( $post_id );
	$clinic = array(
		'@type'              => 'MedicalClinic',
		'@id'                => $url . '#poradnia',
		'name'               => cmo_schema_text( get_post_field( 'post_title', $post_id ) ),
		'url'                => $url,
		'parentOrganization' => array( '@id' => home_url( '/#organization' ) ),
	);

	$description = cmo_schema_text( get_post_field( 'post_content', $post_id ) );
	if ( $description ) {
		$clinic['description'] = $description;
	}

	$images = array();
	foreach ( (array) get_field( 'galeria_zdjec', $post_id ) as $image ) {
		$image_url = is_array( $image ) ? $image['url'] : ( is_numeric( $image ) ? wp_get_attachment_url( $image ) : $image );
		if ( $image_url ) {
			$images[] = $image_url;
		}
	}
	if ( $images ) {
		$clinic['image'] = $images;
	}

	$specialties = array_values( array_filter( (array) get_field( 'medical_specialty', $post_id ) ) );
	if ( $specialties ) {
		$clinic['medicalSpecialty'] = array_map(
			function ( $value ) {
				return 'https://schema.org/' . $value;
			},
			$specialties
		);
	}

	$locations = cmo_schema_places( $post_id );
	if ( $locations ) {
		// Pierwsza placówka z listy daje adres i telefon poradni.
		$clinic += array_intersect_key( $locations[0], array_flip( array( 'address', 'telephone' ) ) );
		if ( count( $locations ) > 1 ) {
			$clinic['location'] = $locations;
		}
	}

	$payment = array();
	if ( get_field( 'is_nfz', $post_id ) ) {
		$payment[] = 'NFZ';
	}
	if ( get_field( 'is_pln', $post_id ) ) {
		$payment[] = __( 'Wizyty prywatne (płatne)', 'cmo' );
	}
	if ( $payment ) {
		$clinic['paymentAccepted'] = implode( ', ', $payment );
	}

	$employees = array_values( cmo_schema_employees( $post_id ) );
	if ( $employees ) {
		$clinic['employee'] = $employees;
	}

	$catalog = cmo_schema_offer_catalog( $post_id );
	if ( $catalog ) {
		$clinic['hasOfferCatalog'] = $catalog;
	}

	return $clinic;
}

/**
 * Dokłada dane do grafu Yoast.
 */
function cmo_schema_graph( $graph ) {
	if ( ! function_exists( 'get_field' ) ) {
		return $graph;
	}

	$post_id = is_singular() ? get_queried_object_id() : 0;
	$clinic  = is_singular( 'specialist' ) ? cmo_schema_clinic( $post_id ) : null;
	// FAQ - na każdej pojedynczej stronie / wpisie, który ma je wypełnione.
	$faq     = $post_id ? cmo_schema_faq( $post_id ) : array();
	$person  = is_singular( 'team' ) ? cmo_schema_profile( $post_id ) : null;
	$team    = is_page_template( 'templates/template_team.php' ) ? cmo_schema_team_list() : null;

	$main_id = CMO_SCHEMA_MAIN_LOCATION_ID;

	foreach ( $graph as &$piece ) {
		$types = isset( $piece['@type'] ) ? (array) $piece['@type'] : array();

		// Organizacja - na wszystkich stronach.
		if ( in_array( 'Organization', $types, true ) ) {
			$piece['@type'] = array_values( array_unique( array_merge( $types, array( 'MedicalOrganization' ) ) ) );
			$piece         += array_filter(
				array(
					'address'   => cmo_schema_address( $main_id ),
					'telephone' => cmo_schema_phone( $main_id ),
					'email'     => CMO_SCHEMA_EMAIL,
				)
			);
		}

		if ( ( $clinic || $faq || $person || $team ) && in_array( 'WebPage', $types, true ) ) {
			// Profil osoby.
			if ( $person ) {
				$types[]             = 'ProfilePage';
				$piece['mainEntity'] = array( '@id' => $person['@id'] );
			}
			// Lista zespołu.
			if ( $team ) {
				$types[]             = 'CollectionPage';
				$piece['mainEntity'] = $team;
			}
			// Strona poradni.
			if ( $clinic ) {
				$types[]        = 'MedicalWebPage';
				$piece['about'] = array( '@id' => $clinic['@id'] );
			}
			if ( $faq ) {
				if ( ! $person && ! $team ) {
					$types[] = 'FAQPage';
				}
				// Na profilu i liście zespołu mainEntity jest już zajęte.
				if ( $person || $team ) {
					$piece['hasPart'] = $faq;
				} else {
					$piece['mainEntity'] = $faq;
				}
			}
			$piece['@type'] = array_values( array_unique( $types ) );
		}
	}
	unset( $piece );

	if ( $clinic ) {
		$graph[] = $clinic;
	}
	if ( $person ) {
		$graph[] = $person;
	}

	return $graph;
}
add_filter( 'wpseo_schema_graph', 'cmo_schema_graph' );

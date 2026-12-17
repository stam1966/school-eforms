<?php
defined( 'ABSPATH' ) || exit;
/* Εποχικό (βήμα 3): εγγραφή στο Ολοήμερο Πρόγραμμα — μόνο Δημοτικό. */
return array(
	'id'              => 'allday',
	'label'           => 'Εγγραφή στο Ολοήμερο Πρόγραμμα',
	'desc'            => 'Δηλώνετε τις ζώνες του Ολοήμερου και την ώρα αποχώρησης του παιδιού σας για το νέο σχολικό έτος.',
	'category'        => 'parents',
	'levels'          => array( 'primary' ),
	'icon'            => 'clock',
	'order'           => 15,
	'default_enabled' => false,
	'season'          => array( '01/06', '30/09' ),
	'subject'         => 'Εγγραφή στο Ολοήμερο – {student|Ονοματεπώνυμο μαθητή} – {class}{section|Τμήμα}',
	'filename'        => 'Εγγραφή_Ολοήμερο_{student}',
	'file_slug'       => 'eggrafi-oloimero',
	'doc_title'       => 'Υπεύθυνη Δήλωση – Εγγραφή στο Ολοήμερο Πρόγραμμα',
	'hint'            => 'Σημειώστε τις ζώνες που θα παρακολουθεί το παιδί και την ώρα που θα αποχωρεί. Για τον τρόπο αποχώρησης (με συνοδό ή χωρίς) υποβάλλεται χωριστά η «Δήλωση αποχώρησης μαθητή».',
	// Μηχαναγνώσιμα στο PDF, για την εισαγωγή στη «Γραμματεία Σχολείου» (χωρίς ΑΔΤ και παρατηρήσεις).
	'pdf_data'        => array( 'student', 'student_gender', 'class', 'section', 'surname', 'name', 'tel', 'date', 'leave_time', 'zone_0', 'zone_1', 'zone_2', 'zone_3', 'zone_4', 'zone_5', 'street', 'no', 'city', 'tk' ),
);

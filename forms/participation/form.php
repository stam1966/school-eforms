<?php
defined( 'ABSPATH' ) || exit;
return array(
	'id'        => 'participation',
	'label'     => 'Συμμετοχή σε δράση ή εκδρομή',
	'desc'      => 'Δηλώνετε αν συναινείτε στη συμμετοχή του παιδιού σας σε εκδρομή, επίσκεψη ή σχολική δράση.',
	'category'  => 'parents',
	'icon'      => 'flag',
	'order'     => 60,
	'default_enabled' => false,
	'gov'             => 'optional', // 0.9.17: δεν απαιτείται gov.gr· αρκεί υπογεγραμμένο
	'subject'   => 'Δήλωση συμμετοχής – {activity|Δράση} – {student|Ονοματεπώνυμο μαθητή} – {class}{section|Τμήμα}',
	'filename'  => 'Δήλωση_Συμμετοχής_{student}',
	'file_slug' => 'dilosi-symmetoxis',
	'doc_title' => 'Υπεύθυνη Δήλωση – Συμμετοχή σε δράση',
	'hint'      => 'Διαλέξτε τη δράση από τη λίστα (ή ανοίξτε τον σύνδεσμο του email του σχολείου): τα στοιχεία της συμπληρώνονται μόνα τους. Αν δεν υπάρχει στη λίστα, γράψτε τη όπως αναφέρεται στην ενημέρωση.',
	'activity_kind' => 'day', // 0.9.15: δράσεις από την καρτέλα «Δράσεις & εκδρομές»
	// Μηχαναγνώσιμα στο PDF (χωρίς ΑΔΤ, παρατηρήσεις και στοιχεία υγείας).
	'pdf_data'  => array( 'drasi', 'activity', 'activity_date', 'activity_place', 'consent', 'student', 'student_gender', 'class', 'section', 'surname', 'name', 'tel', 'date' ),
);

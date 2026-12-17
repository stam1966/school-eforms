<?php
defined( 'ABSPATH' ) || exit;
return array(
	'id'        => 'trip_multi',
	'label'     => 'Πολυήμερη εκδρομή',
	'desc'      => 'Δηλώνετε αν συναινείτε στη συμμετοχή του παιδιού σας σε πολυήμερη εκπαιδευτική εκδρομή.',
	'category'  => 'parents',
	'icon'      => 'bus',
	'order'     => 61,
	'default_enabled' => false,
	'gov'             => 'optional', // 0.9.17: δεν απαιτείται gov.gr· αρκεί υπογεγραμμένο
	'subject'   => 'Δήλωση συμμετοχής – {activity|Εκδρομή} – {student|Ονοματεπώνυμο μαθητή} – {class}{section|Τμήμα}',
	'filename'  => 'Δήλωση_Εκδρομής_{student}',
	'file_slug' => 'dilosi-ekdromis',
	'doc_title' => 'Υπεύθυνη Δήλωση – Πολυήμερη εκδρομή',
	'hint'      => 'Διαλέξτε την εκδρομή από τη λίστα (ή ανοίξτε τον σύνδεσμο του email του σχολείου): προορισμός, ημερομηνίες και κόστος συμπληρώνονται μόνα τους.',
	'activity_kind' => 'multi',
	'pdf_data'  => array( 'drasi', 'activity', 'activity_date', 'activity_date_to', 'activity_place', 'consent', 'student', 'student_gender', 'class', 'section', 'surname', 'name', 'tel', 'date' ),
);

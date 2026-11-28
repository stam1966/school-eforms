<?php
defined( 'ABSPATH' ) || exit;
/*
 * Υπεύθυνη δήλωση ανανέωσης εγγραφής (Β΄ και Γ΄ τάξη), κατά το υπόδειγμα του 2ου Γυμνασίου Λαμίας.
 * Σχολικό έτος: το επόμενο (η ανανέωση γίνεται πριν αρχίσει). Στο Λύκειο τα ε΄ και στ΄ γράφουν «Λύκειο».
 */
// Το σχολικό έτος που αρχίζει τον επόμενο (ή τον τρέχοντα) Σεπτέμβριο: Ιανουάριος–Σεπτέμβριος → φετινό έτος,
// Οκτώβριος–Δεκέμβριος → του επόμενου χρόνου. Ο γονέας μπορεί να το διορθώσει.
$yy    = (int) wp_date( 'Y' );
$y0    = (int) wp_date( 'n' ) >= 10 ? $yy + 1 : $yy;
$next  = $y0 . '-' . ( $y0 + 1 );
$lyk   = 'lykeio' === SEF_Settings::level();
$sch   = $lyk ? 'Λύκειο' : 'Γυμνάσιο';
$schg  = $lyk ? 'Λυκείου' : 'Γυμνασίου';
$gen   = $T->school_gen();
$law   = 'σύμφωνα με το άρθρο 8, παρ. ε)β της 102791/ΓΔ4/2024 Υ.Α. (ΦΕΚ 5130/Β/10-9-2024)';
$T->yd_head(
	array(
		'title'    => 'ΥΠΕΥΘΥΝΗ ΔΗΛΩΣΗ ΑΝΑΝΕΩΣΗΣ ΕΓΓΡΑΦΗΣ',
		'title_cb' => function ( $T ) use ( $next ) {
			echo '<span class="rn-year">ΣΧΟΛ. ΕΤΟΣ ';
			$T->in( 'r_year', array( 'req' => 1, 'class' => 'w-s', 'value' => $next, 'maxlength' => 9, 'aria-label' => 'Σχολικό έτος', 'data' => array( 'blank-text' => $next ) ) );
			echo '</span><br><span class="rn-classes">(ΤΑΞΗ Β΄ ΚΑΙ Γ΄)</span>';
		},
	)
);
?>
<div class="yd-decl rn-body">
	<?php $T->yd_intro(); ?>
	<div class="rn-item">
		<span class="rn-l">α.</span>
		<div class="rn-t">
			<div class="yd-line" role="radiogroup" aria-label="Ιδιότητα" data-req-group="r_rel">
				<span>Είμαι</span>
				<?php $T->radio( 'r_rel', 'mother', 'μητέρα' ); ?>
				<?php $T->radio( 'r_rel', 'father', 'πατέρας' ); ?>
				<?php $T->radio( 'r_rel', 'other', 'άλλο:' ); ?>
				<?php $T->in( 'r_rel_other', array( 'class' => 'w-m', 'data' => array( 'req-if' => 'r_rel=other' ), 'aria-label' => 'Άλλη ιδιότητα' ) ); ?>
				<span>του/της:</span>
			</div>
			<div class="yd-line">
				<?php $T->label( 'r_surname', 'Επώνυμο μαθητή/τριας:' ); ?><?php $T->in( 'r_surname', array( 'req' => 1, 'class' => 'grow' ) ); ?>
				<?php $T->label( 'r_name', 'Όνομα:' ); ?><?php $T->in( 'r_name', array( 'req' => 1, 'class' => 'w-m' ) ); ?>
			</div>
			<div class="yd-line">
				<?php $T->label( 'r_birth', 'Ημ/νία Γέννησης:' ); ?><?php $T->in( 'r_birth', array( 'req' => 1, 'type' => 'date', 'class' => 'w-m' ) ); ?>
				<?php $T->label( 'r_class', 'Τάξη:' ); ?><?php $T->sel( 'r_class', array( 'Β΄', 'Γ΄' ), array( 'req' => 1, 'empty' => '—', 'aria-label' => 'Τάξη' ) ); ?>
			</div>
		</div>
	</div>
	<div class="rn-group" role="radiogroup" aria-label="Κηδεμονία" data-req-group="r_custody">
		<div class="rn-item"><span class="rn-l">β.</span><div class="rn-t"><?php $T->radio( 'r_custody', 'joint', 'Είμαι νόμιμος/η κηδεμόνας ' . $law . ' και ασκώ από κοινού την κηδεμονία με τον έτερο γονέα.' ); ?></div></div>
		<div class="rn-item"><span class="rn-l">γ.</span><div class="rn-t"><?php $T->radio( 'r_custody', 'divorce', 'Είμαι νόμιμος/η κηδεμόνας ' . $law . ' και ασκώ από κοινού νόμιμα την κηδεμονία με τον έτερο γονέα κατόπιν διαζυγίου ή διάστασης και δε μου έχει αφαιρεθεί η γονική μέριμνα.' ); ?></div></div>
		<?php /* 0.9.13: πρόσθετη επιλογή (δεν υπάρχει στο υπόδειγμα), κατόπιν απόφασης χρήστη 28-11 */ ?>
		<div class="rn-item"><span class="rn-l">ή</span><div class="rn-t"><?php $T->radio( 'r_custody', 'sole', 'Είμαι νόμιμος/η κηδεμόνας και ασκώ αποκλειστικά τη γονική μέριμνα του/της μαθητή/τριας.' ); ?></div></div>
	</div>
	<div class="rn-item"><span class="rn-l">δ.</span><div class="rn-t">Έχω λάβει γνώση του Εσωτερικού Κανονισμού Λειτουργίας <?php $T->e( '' !== $gen ? $gen : 'του σχολείου' ); ?> από την ιστοσελίδα του σχολείου και συμφωνώ.</div></div>
	<div class="rn-item"><span class="rn-l">ε.</span><div class="rn-t">Ο/η εγγραφόμενος/η μαθητής/τρια δεν φοιτά σε άλλο <?php $T->e( $sch ); ?> ή σε αντίστοιχα σχολεία/σχολές/εκπαιδευτικά ιδρύματα της αλλοδαπής, σύμφωνα με την παρ. ΙΕ περί Διπλής Φοίτησης.</div></div>
	<div class="rn-item"><span class="rn-l">στ.</span><div class="rn-t">Ο/η εγγραφόμενος/η μαθητής/τρια δεν είναι κάτοχος Απολυτηρίου <?php $T->e( $schg ); ?> ή ισότιμου τίτλου.</div></div>
	<div class="rn-item"><span class="rn-l">ζ.</span><div class="rn-t">
		Αποδέχομαι τον ηλεκτρονικό τρόπο επικοινωνίας/ενημέρωσης από το σχολείο μέσω μηνυμάτων ηλεκτρονικού ταχυδρομείου για ζητήματα σχετικά με την πορεία φοίτησης του/της παραπάνω μαθητή/τριας και για ζητήματα που αφορούν στη λειτουργία του σχολείου στα ακόλουθα στοιχεία:
		<div class="rn-contacts">
			<div class="yd-line"><?php $T->label( 'r_email', 'Ηλεκτρονική Διεύθυνση email:' ); ?><?php $T->in( 'r_email', array( 'req' => 1, 'type' => 'email', 'class' => 'grow', 'autocomplete' => 'email' ) ); ?></div>
			<div class="yd-line"><?php $T->label( 'r_mobile', 'Κινητό τηλέφωνο:' ); ?><?php $T->in( 'r_mobile', array( 'req' => 1, 'type' => 'tel', 'class' => 'grow', 'autocomplete' => 'tel', 'maxlength' => 30 ) ); ?></div>
			<div class="yd-line"><?php $T->label( 'r_phone', 'Σταθερό τηλέφωνο:' ); ?><?php $T->in( 'r_phone', array( 'type' => 'tel', 'class' => 'grow', 'maxlength' => 30 ) ); ?></div>
			<div class="yd-line"><?php $T->label( 'r_phone2', 'Άλλο τηλέφωνο:' ); ?><?php $T->in( 'r_phone2', array( 'type' => 'tel', 'class' => 'grow', 'maxlength' => 30 ) ); ?></div>
		</div>
	</div></div>
	<div class="rn-item"><span class="rn-l">η.</span><div class="rn-t">Για κάθε αλλαγή θα ενημερώνω τη διεύθυνση του σχολείου.</div></div>
</div>
<?php $T->yd_tail(); ?>

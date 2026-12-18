<?php defined( 'ABSPATH' ) || exit; ?>
<div class="ap-cols tk-cols">
	<div class="ap-col">
		<div class="ap-head tk-head">ΠΡΑΞΗ ΑΝΑΛΗΨΗΣ ΥΠΗΡΕΣΙΑΣ</div>
		<div class="ap-row"><?php $T->label( 'fullname', 'Του/Της:' ); ?><?php $T->in( 'fullname', array( 'req' => 1, 'autocomplete' => 'name', 'placeholder' => 'Επώνυμο Όνομα' ) ); ?></div>
		<div class="ap-row"><?php $T->sel( 'role', array( 'Αναπληρωτή/τριας Εκπαιδευτικού', 'Αναπληρωτή/τριας ΕΕΠ', 'Αναπληρωτή/τριας ΕΒΠ' ), array( 'req' => 1, 'aria-label' => 'Ιδιότητα' ) ); ?></div>
		<div class="ap-row"><?php $T->label( 'branch', 'ειδικότητας:' ); ?><?php $T->in( 'branch', array( 'req' => 1, 'maxlength' => 60, 'placeholder' => 'π.χ. ΠΕ70 – Δασκάλων' ) ); ?></div>
		<div class="ap-row"><?php $T->label( 'town', 'κατοίκου:' ); ?><?php $T->in( 'town', array( 'autocomplete' => 'address-level2' ) ); ?></div>
		<div class="ap-row"><?php $T->label( 'street', 'οδός:' ); ?><?php $T->in( 'street', array( 'autocomplete' => 'address-line1' ) ); ?></div>
		<div class="ap-row"><?php $T->label( 'tk', 'Τ.Κ.:' ); ?><?php $T->in( 'tk', array( 'maxlength' => 6, 'inputmode' => 'numeric', 'autocomplete' => 'postal-code' ) ); ?></div>
		<div class="ap-row"><?php $T->label( 'adt', 'Α.Δ.Τ.:' ); ?><?php $T->in( 'adt', array( 'maxlength' => 12 ) ); ?></div>
		<div class="ap-row"><?php $T->label( 'phone', 'Τηλέφωνο:' ); ?><?php $T->in( 'phone', array( 'type' => 'tel' ) ); ?></div>
		<div class="ap-row"><?php $T->label( 'mobile', 'Κινητό:' ); ?><?php $T->in( 'mobile', array( 'type' => 'tel', 'req' => 1, 'autocomplete' => 'tel' ) ); ?></div>
		<div class="ap-row"><?php $T->label( 'email', 'Email:' ); ?><?php $T->in( 'email', array( 'type' => 'email', 'autocomplete' => 'email' ) ); ?></div>
		<p class="ap-sec tk-sec">Πράξη τοποθέτησης – διάθεσης</p>
		<div class="ap-row"><?php $T->label( 'act', 'Αριθμός:' ); ?><?php $T->in( 'act', array( 'maxlength' => 60, 'placeholder' => 'π.χ. 45' ) ); ?></div>
		<div class="ap-row"><?php $T->label( 'act_date', 'Ημερομηνία:' ); ?><?php $T->in( 'act_date', array( 'type' => 'date', 'class' => 'w-m' ) ); ?></div>
		<div class="ap-row"><?php $T->label( 'ada', 'ΑΔΑ:' ); ?><?php $T->in( 'ada', array( 'maxlength' => 30 ) ); ?></div>
	</div>
	<div class="ap-col">
		<div class="ap-head">ΠΡΟΣ<span class="s">Το <?php $T->e( $S['school_name'] ); ?></span></div>
		<div class="ap-req tk-text">
			<p>Αναφέρω ότι σήμερα, <span data-weekday="date"></span> <?php $T->in( 'date', array( 'type' => 'date', 'req' => 1, 'class' => 'w-m', 'aria-label' => 'Ημερομηνία ανάληψης', 'data' => array( 'today' => '1' ) ) ); ?>, παρουσιάστηκα και ανέλαβα υπηρεσία στο <?php $T->e( $S['school_name'] ); ?>.</p>
		</div>
		<div class="ap-sign tk-sign">
			<?php $T->sel( 'signer', array( 'Ο/Η Εκπ/κός/ΕΕΠ/ΕΒΠ', 'Ο εκπαιδευτικός', 'Η εκπαιδευτικός', 'Ο/Η ΕΕΠ', 'Ο/Η ΕΒΠ' ), array( 'aria-label' => 'Ιδιότητα υπογράφοντος' ) ); ?>
			<div class="sp"></div>
			<span class="nm" data-mirror="fullname" aria-hidden="true"></span>
		</div>
		<?php $T->takeover_cert(); ?>
	</div>
</div>
<?php $T->form_logo(); ?>

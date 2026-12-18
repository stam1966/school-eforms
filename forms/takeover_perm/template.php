<?php defined( 'ABSPATH' ) || exit; ?>
<div class="ap-cols tk-cols">
	<div class="ap-col">
		<div class="ap-head tk-head">ΑΝΑΦΟΡΑ ΑΝΑΛΗΨΗΣ ΥΠΗΡΕΣΙΑΣ</div>
		<div class="ap-row"><?php $T->label( 'surname', 'Επώνυμο:' ); ?><?php $T->in( 'surname', array( 'req' => 1, 'autocomplete' => 'family-name' ) ); ?></div>
		<div class="ap-row"><?php $T->label( 'name', 'Όνομα:' ); ?><?php $T->in( 'name', array( 'req' => 1, 'autocomplete' => 'given-name' ) ); ?></div>
		<div class="ap-row"><?php $T->label( 'father', 'Πατρώνυμο:' ); ?><?php $T->in( 'father', array( 'req' => 1 ) ); ?></div>
		<div class="ap-row"><?php $T->label( 'branch', 'Κλάδος:' ); ?><?php $T->in( 'branch', array( 'req' => 1, 'maxlength' => 60, 'placeholder' => 'π.χ. ΠΕ70 – Δασκάλων' ) ); ?></div>
		<div class="ap-row"><?php $T->label( 'organic', 'Οργανική θέση:' ); ?><?php $T->in( 'organic', array( 'maxlength' => 100 ) ); ?></div>
		<div class="ap-row"><?php $T->label( 'adt', 'ΑΔΤ:' ); ?><?php $T->in( 'adt', array( 'maxlength' => 12 ) ); ?></div>
		<div class="ap-row"><?php $T->label( 'registry', 'Α.Μ.:' ); ?><?php $T->in( 'registry', array( 'maxlength' => 20 ) ); ?></div>
		<p class="ap-sec tk-sec">Διεύθυνση κατοικίας</p>
		<div class="ap-row"><?php $T->label( 'town', 'Τόπος:' ); ?><?php $T->in( 'town', array( 'autocomplete' => 'address-level2' ) ); ?></div>
		<div class="ap-row"><?php $T->label( 'street', 'Οδός:' ); ?><?php $T->in( 'street', array( 'autocomplete' => 'address-line1' ) ); ?></div>
		<div class="ap-row"><?php $T->label( 'number', 'Αριθμός:' ); ?><?php $T->in( 'number', array( 'class' => 'w-s', 'maxlength' => 10 ) ); ?><?php $T->label( 'tk', 'Τ.Κ.:' ); ?><?php $T->in( 'tk', array( 'maxlength' => 6, 'inputmode' => 'numeric', 'autocomplete' => 'postal-code' ) ); ?></div>
		<p class="ap-sec tk-sec">Επικοινωνία</p>
		<div class="ap-row"><?php $T->label( 'phone', 'Σταθερό τηλ.:' ); ?><?php $T->in( 'phone', array( 'type' => 'tel' ) ); ?></div>
		<div class="ap-row"><?php $T->label( 'mobile', 'Κινητό:' ); ?><?php $T->in( 'mobile', array( 'type' => 'tel', 'req' => 1, 'autocomplete' => 'tel' ) ); ?></div>
		<div class="ap-row"><?php $T->label( 'email', 'Email:' ); ?><?php $T->in( 'email', array( 'type' => 'email', 'autocomplete' => 'email' ) ); ?></div>
	</div>
	<div class="ap-col">
		<div class="ap-head">ΠΡΟΣ<span class="s">Το <?php $T->e( $S['school_name'] ); ?></span></div>
		<div class="ap-req tk-text">
			<p>Αναφέρω ότι σήμερα, <span data-weekday="date"></span> <?php $T->in( 'date', array( 'type' => 'date', 'req' => 1, 'class' => 'w-m', 'aria-label' => 'Ημερομηνία ανάληψης', 'data' => array( 'today' => '1' ) ) ); ?>, παρουσιάστηκα στο <?php $T->e( $S['school_name'] ); ?> και ανέλαβα κανονικά υπηρεσία.</p>
		</div>
		<div class="ap-sign tk-sign">
			<?php $T->sel( 'signer', array( 'Ο/Η εκπαιδευτικός', 'Ο εκπαιδευτικός', 'Η εκπαιδευτικός' ), array( 'aria-label' => 'Ο ή η εκπαιδευτικός' ) ); ?>
			<div class="sp"></div>
			<span class="nm" data-mirror="name surname" aria-hidden="true"></span>
		</div>
		<?php $T->takeover_cert(); ?>
	</div>
</div>

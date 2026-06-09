08/06/2026
ALTER TABLE `orders` 
	ADD is_new BOOLEAN NULL DEFAULT TRUE AFTER `status`,
	ADD is_accepted BOOLEAN NULL DEFAULT NULL AFTER is_new,
	ADD is_confirmed BOOLEAN NULL DEFAULT NULL AFTER is_accepted,
	ADD is_delivered BOOLEAN NULL DEFAULT NULL AFTER is_confirmed,
	ADD is_paid_before BOOLEAN NULL DEFAULT NULL AFTER is_delivered,
	ADD is_paid BOOLEAN NULL DEFAULT NULL AFTER is_paid_before
    ;


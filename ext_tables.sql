#
# All other columns (system fields, title, address, relations, ...) are created by TYPO3 from the TCA.
#

CREATE TABLE tx_chanathale_location (
	latitude decimal(20,16) DEFAULT '0.0000000000000000' NOT NULL,
	longitude decimal(20,16) DEFAULT '0.0000000000000000' NOT NULL
);

CREATE TABLE tx_chanathale_category (
);

CREATE TABLE tx_chanathale_subcategory (
);

CREATE TABLE tx_chanathale_radius (
);

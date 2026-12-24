BEGIN TRANSACTION;
CREATE TABLE generator_load_capacities (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    generator_id    INTEGER NOT NULL,
    load_type       TEXT NOT NULL CHECK (load_type IN ('Aircon', 'Motor')),
    hp_rating       TEXT NOT NULL,
    quantity_text   TEXT,
    FOREIGN KEY (generator_id) REFERENCES generators(id) ON DELETE CASCADE
);
INSERT INTO "generator_load_capacities" VALUES(1,1,'Aircon','1hp','1');
INSERT INTO "generator_load_capacities" VALUES(2,1,'Aircon','1.5hp','1');
INSERT INTO "generator_load_capacities" VALUES(3,1,'Aircon','2hp','1');
INSERT INTO "generator_load_capacities" VALUES(4,1,'Motor','1hp','1');
INSERT INTO "generator_load_capacities" VALUES(5,1,'Motor','1.5hp','1');
INSERT INTO "generator_load_capacities" VALUES(6,1,'Motor','2hp','1');
INSERT INTO "generator_load_capacities" VALUES(7,2,'Aircon','1hp','22 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(8,2,'Aircon','1.5hp','14 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(9,2,'Aircon','2hp','10 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(10,2,'Aircon','2.5hp','7 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(11,2,'Aircon','3hp','4 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(12,2,'Motor','1hp','15 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(13,2,'Motor','1.5hp','9 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(14,2,'Motor','2hp','6 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(15,2,'Motor','2.5hp','4 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(16,2,'Motor','3hp','2 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(17,3,'Aircon','1hp','6');
INSERT INTO "generator_load_capacities" VALUES(18,3,'Aircon','1.5hp','3');
INSERT INTO "generator_load_capacities" VALUES(19,3,'Aircon','2hp','2');
INSERT INTO "generator_load_capacities" VALUES(20,3,'Aircon','2.5hp','2');
INSERT INTO "generator_load_capacities" VALUES(21,3,'Aircon','3hp','1');
INSERT INTO "generator_load_capacities" VALUES(22,3,'Motor','1hp','5');
INSERT INTO "generator_load_capacities" VALUES(23,3,'Motor','1.5hp','3');
INSERT INTO "generator_load_capacities" VALUES(24,3,'Motor','2hp','2');
INSERT INTO "generator_load_capacities" VALUES(25,3,'Motor','2.5hp','2');
INSERT INTO "generator_load_capacities" VALUES(26,3,'Motor','3hp','1');
INSERT INTO "generator_load_capacities" VALUES(27,4,'Aircon','1hp','10');
INSERT INTO "generator_load_capacities" VALUES(28,4,'Aircon','1.5hp','8');
INSERT INTO "generator_load_capacities" VALUES(29,4,'Aircon','2hp','6');
INSERT INTO "generator_load_capacities" VALUES(30,4,'Aircon','2.5hp','4');
INSERT INTO "generator_load_capacities" VALUES(31,4,'Aircon','3hp','2');
INSERT INTO "generator_load_capacities" VALUES(32,4,'Motor','1hp','8');
INSERT INTO "generator_load_capacities" VALUES(33,4,'Motor','1.5hp','6');
INSERT INTO "generator_load_capacities" VALUES(34,4,'Motor','2hp','4');
INSERT INTO "generator_load_capacities" VALUES(35,4,'Motor','2.5hp','2');
INSERT INTO "generator_load_capacities" VALUES(36,4,'Motor','3hp','2');
INSERT INTO "generator_load_capacities" VALUES(37,5,'Aircon','1hp','12');
INSERT INTO "generator_load_capacities" VALUES(38,5,'Aircon','1.5hp','8');
INSERT INTO "generator_load_capacities" VALUES(39,5,'Aircon','2hp','6');
INSERT INTO "generator_load_capacities" VALUES(40,5,'Aircon','2.5hp','4');
INSERT INTO "generator_load_capacities" VALUES(41,5,'Aircon','3hp','3');
INSERT INTO "generator_load_capacities" VALUES(42,5,'Motor','1hp','9');
INSERT INTO "generator_load_capacities" VALUES(43,5,'Motor','1.5hp','6');
INSERT INTO "generator_load_capacities" VALUES(44,5,'Motor','2hp','4');
INSERT INTO "generator_load_capacities" VALUES(45,5,'Motor','2.5hp','3');
INSERT INTO "generator_load_capacities" VALUES(46,5,'Motor','3hp','2');
INSERT INTO "generator_load_capacities" VALUES(47,6,'Aircon','1hp','8');
INSERT INTO "generator_load_capacities" VALUES(48,6,'Aircon','1.5hp','6');
INSERT INTO "generator_load_capacities" VALUES(49,6,'Aircon','2hp','4');
INSERT INTO "generator_load_capacities" VALUES(50,6,'Aircon','2.5hp','2');
INSERT INTO "generator_load_capacities" VALUES(51,6,'Aircon','3hp','2');
INSERT INTO "generator_load_capacities" VALUES(52,6,'Motor','1hp','8');
INSERT INTO "generator_load_capacities" VALUES(53,6,'Motor','1.5hp','6');
INSERT INTO "generator_load_capacities" VALUES(54,6,'Motor','2hp','4');
INSERT INTO "generator_load_capacities" VALUES(55,6,'Motor','2.5hp','2');
INSERT INTO "generator_load_capacities" VALUES(56,6,'Motor','3hp','2');
INSERT INTO "generator_load_capacities" VALUES(57,7,'Aircon','1hp','12 - 8');
INSERT INTO "generator_load_capacities" VALUES(58,7,'Aircon','1.5hp','8 - 6');
INSERT INTO "generator_load_capacities" VALUES(59,7,'Aircon','2hp','6 - 4');
INSERT INTO "generator_load_capacities" VALUES(60,7,'Aircon','2.5hp','4 - 2');
INSERT INTO "generator_load_capacities" VALUES(61,7,'Aircon','3hp','3 - 2');
INSERT INTO "generator_load_capacities" VALUES(62,7,'Motor','1hp','9 - 7');
INSERT INTO "generator_load_capacities" VALUES(63,7,'Motor','1.5hp','6 - 5');
INSERT INTO "generator_load_capacities" VALUES(64,7,'Motor','2hp','4 - 3');
INSERT INTO "generator_load_capacities" VALUES(65,7,'Motor','2.5hp','3 - 2');
INSERT INTO "generator_load_capacities" VALUES(66,7,'Motor','3hp','2 - 2');
INSERT INTO "generator_load_capacities" VALUES(67,8,'Aircon','1hp','8');
INSERT INTO "generator_load_capacities" VALUES(68,8,'Aircon','1.5hp','6');
INSERT INTO "generator_load_capacities" VALUES(69,8,'Aircon','2hp','4');
INSERT INTO "generator_load_capacities" VALUES(70,8,'Aircon','2.5hp','2');
INSERT INTO "generator_load_capacities" VALUES(71,8,'Aircon','3hp','2');
INSERT INTO "generator_load_capacities" VALUES(72,8,'Motor','1hp','8');
INSERT INTO "generator_load_capacities" VALUES(73,8,'Motor','1.5hp','6');
INSERT INTO "generator_load_capacities" VALUES(74,8,'Motor','2hp','4');
INSERT INTO "generator_load_capacities" VALUES(75,8,'Motor','2.5hp','2');
INSERT INTO "generator_load_capacities" VALUES(76,8,'Motor','3hp','2');
INSERT INTO "generator_load_capacities" VALUES(77,9,'Aircon','1hp','8');
INSERT INTO "generator_load_capacities" VALUES(78,9,'Aircon','1.5hp','6');
INSERT INTO "generator_load_capacities" VALUES(79,9,'Aircon','2hp','4');
INSERT INTO "generator_load_capacities" VALUES(80,9,'Aircon','2.5hp','2');
INSERT INTO "generator_load_capacities" VALUES(81,9,'Aircon','3hp','2');
INSERT INTO "generator_load_capacities" VALUES(82,9,'Motor','1hp','8');
INSERT INTO "generator_load_capacities" VALUES(83,9,'Motor','1.5hp','6');
INSERT INTO "generator_load_capacities" VALUES(84,9,'Motor','2hp','4');
INSERT INTO "generator_load_capacities" VALUES(85,9,'Motor','2.5hp','2');
INSERT INTO "generator_load_capacities" VALUES(86,9,'Motor','3hp','2');
INSERT INTO "generator_load_capacities" VALUES(87,10,'Aircon','1hp','8');
INSERT INTO "generator_load_capacities" VALUES(88,10,'Aircon','1.5hp','6');
INSERT INTO "generator_load_capacities" VALUES(89,10,'Aircon','2hp','4');
INSERT INTO "generator_load_capacities" VALUES(90,10,'Aircon','2.5hp','2');
INSERT INTO "generator_load_capacities" VALUES(91,10,'Aircon','3hp','2');
INSERT INTO "generator_load_capacities" VALUES(92,10,'Motor','1hp','8');
INSERT INTO "generator_load_capacities" VALUES(93,10,'Motor','1.5hp','6');
INSERT INTO "generator_load_capacities" VALUES(94,10,'Motor','2hp','4');
INSERT INTO "generator_load_capacities" VALUES(95,10,'Motor','2.5hp','2');
INSERT INTO "generator_load_capacities" VALUES(96,10,'Motor','3hp','2');
INSERT INTO "generator_load_capacities" VALUES(97,11,'Aircon','1hp','8');
INSERT INTO "generator_load_capacities" VALUES(98,11,'Aircon','1.5hp','6');
INSERT INTO "generator_load_capacities" VALUES(99,11,'Aircon','2hp','4');
INSERT INTO "generator_load_capacities" VALUES(100,11,'Aircon','2.5hp','2');
INSERT INTO "generator_load_capacities" VALUES(101,11,'Aircon','3hp','2');
INSERT INTO "generator_load_capacities" VALUES(102,11,'Motor','1hp','8');
INSERT INTO "generator_load_capacities" VALUES(103,11,'Motor','1.5hp','6');
INSERT INTO "generator_load_capacities" VALUES(104,11,'Motor','2hp','4');
INSERT INTO "generator_load_capacities" VALUES(105,11,'Motor','2.5hp','2');
INSERT INTO "generator_load_capacities" VALUES(106,11,'Motor','3hp','2');
INSERT INTO "generator_load_capacities" VALUES(107,12,'Aircon','1hp','8');
INSERT INTO "generator_load_capacities" VALUES(108,12,'Aircon','1.5hp','6');
INSERT INTO "generator_load_capacities" VALUES(109,12,'Aircon','2hp','4');
INSERT INTO "generator_load_capacities" VALUES(110,12,'Aircon','2.5hp','2');
INSERT INTO "generator_load_capacities" VALUES(111,12,'Aircon','3hp','2');
INSERT INTO "generator_load_capacities" VALUES(112,12,'Motor','1hp','8');
INSERT INTO "generator_load_capacities" VALUES(113,12,'Motor','1.5hp','6');
INSERT INTO "generator_load_capacities" VALUES(114,12,'Motor','2hp','4');
INSERT INTO "generator_load_capacities" VALUES(115,12,'Motor','2.5hp','2');
INSERT INTO "generator_load_capacities" VALUES(116,12,'Motor','3hp','2');
INSERT INTO "generator_load_capacities" VALUES(117,13,'Aircon','1hp','60');
INSERT INTO "generator_load_capacities" VALUES(118,13,'Aircon','1.5hp','40 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(119,13,'Aircon','2hp','30 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(120,13,'Aircon','2.5hp','24 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(121,13,'Aircon','3hp','20 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(122,13,'Motor','1hp','46');
INSERT INTO "generator_load_capacities" VALUES(123,13,'Motor','1.5hp','30 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(124,13,'Motor','2hp','23 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(125,13,'Motor','2.5hp','18 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(126,13,'Motor','3hp','15 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(127,14,'Aircon','1hp','27 လုံး');
INSERT INTO "generator_load_capacities" VALUES(128,14,'Aircon','1.5hp','18 လုံး');
INSERT INTO "generator_load_capacities" VALUES(129,14,'Aircon','2hp','13 လုံး');
INSERT INTO "generator_load_capacities" VALUES(130,14,'Aircon','2.5hp','10 လုံး');
INSERT INTO "generator_load_capacities" VALUES(131,14,'Aircon','3hp','8 လုံး');
INSERT INTO "generator_load_capacities" VALUES(132,14,'Motor','1hp','17 + လုံး');
INSERT INTO "generator_load_capacities" VALUES(133,14,'Motor','1.5hp','12 + လုံး');
INSERT INTO "generator_load_capacities" VALUES(134,14,'Motor','2hp','9 + လုံး');
INSERT INTO "generator_load_capacities" VALUES(135,14,'Motor','2.5hp','7 + လုံး');
INSERT INTO "generator_load_capacities" VALUES(136,14,'Motor','3hp','5 + လုံး');
INSERT INTO "generator_load_capacities" VALUES(137,15,'Aircon','1hp','15');
INSERT INTO "generator_load_capacities" VALUES(138,15,'Aircon','1.5hp','10');
INSERT INTO "generator_load_capacities" VALUES(139,15,'Aircon','2hp','7');
INSERT INTO "generator_load_capacities" VALUES(140,15,'Aircon','2.5hp','5');
INSERT INTO "generator_load_capacities" VALUES(141,15,'Aircon','3hp','3');
INSERT INTO "generator_load_capacities" VALUES(142,15,'Motor','1hp','11');
INSERT INTO "generator_load_capacities" VALUES(143,15,'Motor','1.5hp','7');
INSERT INTO "generator_load_capacities" VALUES(144,15,'Motor','2hp','5');
INSERT INTO "generator_load_capacities" VALUES(145,15,'Motor','2.5hp','3');
INSERT INTO "generator_load_capacities" VALUES(146,15,'Motor','3hp','2');
INSERT INTO "generator_load_capacities" VALUES(147,16,'Aircon','1hp','3');
INSERT INTO "generator_load_capacities" VALUES(148,16,'Aircon','1.5hp','2');
INSERT INTO "generator_load_capacities" VALUES(149,16,'Aircon','2hp','1');
INSERT INTO "generator_load_capacities" VALUES(150,16,'Aircon','2.5hp','1');
INSERT INTO "generator_load_capacities" VALUES(151,16,'Aircon','3hp','1');
INSERT INTO "generator_load_capacities" VALUES(152,16,'Motor','1hp','2');
INSERT INTO "generator_load_capacities" VALUES(153,16,'Motor','1.5hp','1');
INSERT INTO "generator_load_capacities" VALUES(154,16,'Motor','2hp','1');
INSERT INTO "generator_load_capacities" VALUES(155,16,'Motor','2.5hp','1');
INSERT INTO "generator_load_capacities" VALUES(156,17,'Aircon','1hp','5 လုံး + Lighting');
INSERT INTO "generator_load_capacities" VALUES(157,17,'Aircon','1.5hp','3 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(158,17,'Aircon','2hp','2 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(159,17,'Aircon','2.5hp','1 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(160,17,'Aircon','3hp','1 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(161,17,'Motor','1hp','4 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(162,17,'Motor','1.5hp','3 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(163,17,'Motor','2hp','2 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(164,17,'Motor','2.5hp','2 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(165,17,'Motor','3hp','1 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(166,18,'Aircon','1hp','5 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(167,18,'Aircon','1.5hp','3');
INSERT INTO "generator_load_capacities" VALUES(168,18,'Aircon','2hp','2');
INSERT INTO "generator_load_capacities" VALUES(169,18,'Aircon','2.5hp','1');
INSERT INTO "generator_load_capacities" VALUES(170,18,'Aircon','3hp','1');
INSERT INTO "generator_load_capacities" VALUES(171,18,'Motor','1hp','4 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(172,18,'Motor','1.5hp','3 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(173,18,'Motor','2hp','2 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(174,18,'Motor','2.5hp','2 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(175,18,'Motor','3hp','1 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(176,19,'Aircon','1hp','4 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(177,19,'Aircon','1.5hp','3');
INSERT INTO "generator_load_capacities" VALUES(178,19,'Aircon','2hp','2');
INSERT INTO "generator_load_capacities" VALUES(179,19,'Aircon','2.5hp','2');
INSERT INTO "generator_load_capacities" VALUES(180,19,'Aircon','3hp','1');
INSERT INTO "generator_load_capacities" VALUES(181,19,'Motor','1hp','3');
INSERT INTO "generator_load_capacities" VALUES(182,19,'Motor','1.5hp','2');
INSERT INTO "generator_load_capacities" VALUES(183,19,'Motor','2hp','1');
INSERT INTO "generator_load_capacities" VALUES(184,19,'Motor','2.5hp','1');
INSERT INTO "generator_load_capacities" VALUES(185,19,'Motor','3hp','1');
INSERT INTO "generator_load_capacities" VALUES(186,20,'Aircon','1hp','8 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(187,20,'Aircon','1.5hp','5 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(188,20,'Aircon','2hp','3 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(189,20,'Aircon','2.5hp','2 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(190,20,'Aircon','3hp','2 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(191,20,'Motor','1hp','7 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(192,20,'Motor','1.5hp','5 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(193,20,'Motor','2hp','3 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(194,20,'Motor','2.5hp','2 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(195,20,'Motor','3hp','2 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(196,21,'Aircon','1hp','4 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(197,21,'Aircon','1.5hp','3 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(198,21,'Aircon','2hp','2 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(199,21,'Aircon','2.5hp','1 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(200,21,'Aircon','3hp','1 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(201,21,'Motor','1hp','4 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(202,21,'Motor','1.5hp','3 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(203,21,'Motor','2hp','2 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(204,21,'Motor','2.5hp','1 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(205,21,'Motor','3hp','1 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(206,22,'Aircon','1hp','2');
INSERT INTO "generator_load_capacities" VALUES(207,22,'Aircon','1.5hp','1');
INSERT INTO "generator_load_capacities" VALUES(208,22,'Aircon','2hp','1');
INSERT INTO "generator_load_capacities" VALUES(209,22,'Motor','1hp','2');
INSERT INTO "generator_load_capacities" VALUES(210,22,'Motor','1.5hp','1');
INSERT INTO "generator_load_capacities" VALUES(211,22,'Motor','2hp','1');
INSERT INTO "generator_load_capacities" VALUES(212,23,'Aircon','1hp','13');
INSERT INTO "generator_load_capacities" VALUES(213,23,'Aircon','1.5hp','10');
INSERT INTO "generator_load_capacities" VALUES(214,23,'Aircon','2hp','8');
INSERT INTO "generator_load_capacities" VALUES(215,23,'Aircon','2.5hp','6');
INSERT INTO "generator_load_capacities" VALUES(216,23,'Aircon','3hp','3');
INSERT INTO "generator_load_capacities" VALUES(217,23,'Motor','1hp','10');
INSERT INTO "generator_load_capacities" VALUES(218,23,'Motor','1.5hp','8');
INSERT INTO "generator_load_capacities" VALUES(219,23,'Motor','2hp','6');
INSERT INTO "generator_load_capacities" VALUES(220,23,'Motor','2.5hp','3');
INSERT INTO "generator_load_capacities" VALUES(221,23,'Motor','3hp','3');
INSERT INTO "generator_load_capacities" VALUES(222,24,'Aircon','1hp','10');
INSERT INTO "generator_load_capacities" VALUES(223,24,'Aircon','1.5hp','8');
INSERT INTO "generator_load_capacities" VALUES(224,24,'Aircon','2hp','6');
INSERT INTO "generator_load_capacities" VALUES(225,24,'Aircon','2.5hp','4');
INSERT INTO "generator_load_capacities" VALUES(226,24,'Aircon','3hp','3');
INSERT INTO "generator_load_capacities" VALUES(227,24,'Motor','1hp','9');
INSERT INTO "generator_load_capacities" VALUES(228,24,'Motor','1.5hp','7');
INSERT INTO "generator_load_capacities" VALUES(229,24,'Motor','2hp','5');
INSERT INTO "generator_load_capacities" VALUES(230,24,'Motor','2.5hp','3');
INSERT INTO "generator_load_capacities" VALUES(231,24,'Motor','3hp','2');
INSERT INTO "generator_load_capacities" VALUES(232,25,'Aircon','1hp','14 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(233,25,'Aircon','1.5hp','9 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(234,25,'Aircon','2hp','7 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(235,25,'Aircon','2.5hp','5 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(236,25,'Aircon','3hp','3 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(237,25,'Motor','1hp','10 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(238,25,'Motor','1.5hp','7 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(239,25,'Motor','2hp','5 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(240,25,'Motor','2.5hp','3 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(241,25,'Motor','3hp','2 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(242,26,'Aircon','1hp','1');
INSERT INTO "generator_load_capacities" VALUES(243,26,'Aircon','1.5hp','1');
INSERT INTO "generator_load_capacities" VALUES(244,26,'Aircon','2hp','1');
INSERT INTO "generator_load_capacities" VALUES(245,26,'Motor','1hp','1');
INSERT INTO "generator_load_capacities" VALUES(246,26,'Motor','1.5hp','1');
INSERT INTO "generator_load_capacities" VALUES(247,26,'Motor','2hp','1');
INSERT INTO "generator_load_capacities" VALUES(248,27,'Aircon','1hp','8');
INSERT INTO "generator_load_capacities" VALUES(249,27,'Aircon','1.5hp','6');
INSERT INTO "generator_load_capacities" VALUES(250,27,'Aircon','2hp','4');
INSERT INTO "generator_load_capacities" VALUES(251,27,'Aircon','2.5hp','2');
INSERT INTO "generator_load_capacities" VALUES(252,27,'Aircon','3hp','2');
INSERT INTO "generator_load_capacities" VALUES(253,27,'Motor','1hp','6');
INSERT INTO "generator_load_capacities" VALUES(254,27,'Motor','1.5hp','4');
INSERT INTO "generator_load_capacities" VALUES(255,27,'Motor','2hp','3');
INSERT INTO "generator_load_capacities" VALUES(256,27,'Motor','2.5hp','2');
INSERT INTO "generator_load_capacities" VALUES(257,27,'Motor','3hp','2');
INSERT INTO "generator_load_capacities" VALUES(258,28,'Aircon','1hp','6 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(259,28,'Aircon','1.5hp','4 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(260,28,'Aircon','2hp','2 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(261,28,'Aircon','2.5hp','2 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(262,28,'Aircon','3hp','1 လုံး');
INSERT INTO "generator_load_capacities" VALUES(263,28,'Motor','1hp','4 + Lighting + Other');
INSERT INTO "generator_load_capacities" VALUES(264,28,'Motor','1.5hp','3 + Lighting + Other');
INSERT INTO "generator_load_capacities" VALUES(265,28,'Motor','2hp','2 + Lighting + Other');
INSERT INTO "generator_load_capacities" VALUES(266,28,'Motor','2.5hp','2 + Lighting + Other');
INSERT INTO "generator_load_capacities" VALUES(267,28,'Motor','3hp','1 + Lighting + Other');
INSERT INTO "generator_load_capacities" VALUES(268,29,'Aircon','1hp','54');
INSERT INTO "generator_load_capacities" VALUES(269,29,'Aircon','1.5hp','36');
INSERT INTO "generator_load_capacities" VALUES(270,29,'Aircon','2hp','27');
INSERT INTO "generator_load_capacities" VALUES(271,29,'Aircon','2.5hp','21');
INSERT INTO "generator_load_capacities" VALUES(272,29,'Aircon','3hp','18');
INSERT INTO "generator_load_capacities" VALUES(273,29,'Motor','1hp','41');
INSERT INTO "generator_load_capacities" VALUES(274,29,'Motor','1.5hp','27');
INSERT INTO "generator_load_capacities" VALUES(275,29,'Motor','2hp','20');
INSERT INTO "generator_load_capacities" VALUES(276,29,'Motor','2.5hp','16');
INSERT INTO "generator_load_capacities" VALUES(277,29,'Motor','3hp','13');
INSERT INTO "generator_load_capacities" VALUES(278,30,'Aircon','1hp','12 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(279,30,'Aircon','1.5hp','6 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(280,30,'Aircon','2hp','4 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(281,30,'Aircon','2.5hp','2 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(282,30,'Aircon','3hp','2 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(283,30,'Motor','1hp','8');
INSERT INTO "generator_load_capacities" VALUES(284,30,'Motor','1.5hp','6');
INSERT INTO "generator_load_capacities" VALUES(285,30,'Motor','2hp','4');
INSERT INTO "generator_load_capacities" VALUES(286,30,'Motor','2.5hp','2');
INSERT INTO "generator_load_capacities" VALUES(287,30,'Motor','3hp','1');
INSERT INTO "generator_load_capacities" VALUES(288,31,'Aircon','1hp','4');
INSERT INTO "generator_load_capacities" VALUES(289,31,'Aircon','1.5hp','2');
INSERT INTO "generator_load_capacities" VALUES(290,31,'Aircon','2hp','2');
INSERT INTO "generator_load_capacities" VALUES(291,31,'Aircon','2.5hp','1');
INSERT INTO "generator_load_capacities" VALUES(292,31,'Aircon','3hp','1');
INSERT INTO "generator_load_capacities" VALUES(293,31,'Motor','1hp','3');
INSERT INTO "generator_load_capacities" VALUES(294,31,'Motor','1.5hp','2');
INSERT INTO "generator_load_capacities" VALUES(295,31,'Motor','2hp','1');
INSERT INTO "generator_load_capacities" VALUES(296,31,'Motor','2.5hp','1');
INSERT INTO "generator_load_capacities" VALUES(297,32,'Aircon','1hp','7');
INSERT INTO "generator_load_capacities" VALUES(298,32,'Aircon','1.5hp','5');
INSERT INTO "generator_load_capacities" VALUES(299,32,'Aircon','2hp','3');
INSERT INTO "generator_load_capacities" VALUES(300,32,'Aircon','2.5hp','2');
INSERT INTO "generator_load_capacities" VALUES(301,32,'Aircon','3hp','2');
INSERT INTO "generator_load_capacities" VALUES(302,32,'Motor','1hp','6');
INSERT INTO "generator_load_capacities" VALUES(303,32,'Motor','1.5hp','4');
INSERT INTO "generator_load_capacities" VALUES(304,32,'Motor','2hp','3');
INSERT INTO "generator_load_capacities" VALUES(305,32,'Motor','2.5hp','2');
INSERT INTO "generator_load_capacities" VALUES(306,32,'Motor','3hp','2');
INSERT INTO "generator_load_capacities" VALUES(307,33,'Aircon','1hp','10 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(308,33,'Aircon','1.5hp','8');
INSERT INTO "generator_load_capacities" VALUES(309,33,'Aircon','2hp','6');
INSERT INTO "generator_load_capacities" VALUES(310,33,'Aircon','2.5hp','3');
INSERT INTO "generator_load_capacities" VALUES(311,33,'Aircon','3hp','2');
INSERT INTO "generator_load_capacities" VALUES(312,33,'Motor','1hp','8');
INSERT INTO "generator_load_capacities" VALUES(313,33,'Motor','1.5hp','6');
INSERT INTO "generator_load_capacities" VALUES(314,33,'Motor','2hp','4');
INSERT INTO "generator_load_capacities" VALUES(315,33,'Motor','2.5hp','2');
INSERT INTO "generator_load_capacities" VALUES(316,33,'Motor','3hp','2');
INSERT INTO "generator_load_capacities" VALUES(317,35,'Aircon','1hp','30');
INSERT INTO "generator_load_capacities" VALUES(318,35,'Aircon','1.5hp','20 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(319,35,'Aircon','2hp','15 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(320,35,'Aircon','2.5hp','12 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(321,35,'Aircon','3hp','10 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(322,35,'Motor','1hp','23');
INSERT INTO "generator_load_capacities" VALUES(323,35,'Motor','1.5hp','15 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(324,35,'Motor','2hp','11 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(325,35,'Motor','2.5hp','9 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(326,35,'Motor','3hp','7 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(327,36,'Aircon','1hp','2');
INSERT INTO "generator_load_capacities" VALUES(328,36,'Aircon','1.5hp','1');
INSERT INTO "generator_load_capacities" VALUES(329,36,'Aircon','2hp','1');
INSERT INTO "generator_load_capacities" VALUES(330,36,'Motor','1hp','2');
INSERT INTO "generator_load_capacities" VALUES(331,36,'Motor','1.5hp','1');
INSERT INTO "generator_load_capacities" VALUES(332,36,'Motor','2hp','1');
INSERT INTO "generator_load_capacities" VALUES(333,38,'Aircon','1hp','4 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(334,38,'Aircon','1.5hp','3 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(335,38,'Aircon','2hp','2 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(336,38,'Aircon','2.5hp','1 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(337,38,'Aircon','3hp','1 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(338,38,'Motor','1hp','4 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(339,38,'Motor','1.5hp','3 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(340,38,'Motor','2hp','2 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(341,38,'Motor','2.5hp','1 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(342,38,'Motor','3hp','1 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(343,39,'Aircon','1hp','4 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(344,39,'Aircon','1.5hp','3');
INSERT INTO "generator_load_capacities" VALUES(345,39,'Aircon','2hp','2');
INSERT INTO "generator_load_capacities" VALUES(346,39,'Aircon','2.5hp','1');
INSERT INTO "generator_load_capacities" VALUES(347,39,'Aircon','3hp','1');
INSERT INTO "generator_load_capacities" VALUES(348,39,'Motor','1hp','4');
INSERT INTO "generator_load_capacities" VALUES(349,39,'Motor','1.5hp','3');
INSERT INTO "generator_load_capacities" VALUES(350,39,'Motor','2hp','2');
INSERT INTO "generator_load_capacities" VALUES(351,39,'Motor','2.5hp','1');
INSERT INTO "generator_load_capacities" VALUES(352,39,'Motor','3hp','1');
INSERT INTO "generator_load_capacities" VALUES(353,40,'Aircon','1hp','5');
INSERT INTO "generator_load_capacities" VALUES(354,40,'Aircon','1.5hp','3');
INSERT INTO "generator_load_capacities" VALUES(355,40,'Aircon','2hp','2');
INSERT INTO "generator_load_capacities" VALUES(356,40,'Aircon','2.5hp','1');
INSERT INTO "generator_load_capacities" VALUES(357,40,'Aircon','3hp','1');
INSERT INTO "generator_load_capacities" VALUES(358,40,'Motor','1hp','5');
INSERT INTO "generator_load_capacities" VALUES(359,40,'Motor','1.5hp','3');
INSERT INTO "generator_load_capacities" VALUES(360,40,'Motor','2hp','2');
INSERT INTO "generator_load_capacities" VALUES(361,40,'Motor','2.5hp','1');
INSERT INTO "generator_load_capacities" VALUES(362,40,'Motor','3hp','1');
INSERT INTO "generator_load_capacities" VALUES(363,41,'Aircon','1hp','10');
INSERT INTO "generator_load_capacities" VALUES(364,41,'Aircon','1.5hp','8');
INSERT INTO "generator_load_capacities" VALUES(365,41,'Aircon','2hp','6');
INSERT INTO "generator_load_capacities" VALUES(366,41,'Aircon','2.5hp','4');
INSERT INTO "generator_load_capacities" VALUES(367,41,'Aircon','3hp','2');
INSERT INTO "generator_load_capacities" VALUES(368,41,'Motor','1hp','8');
INSERT INTO "generator_load_capacities" VALUES(369,41,'Motor','1.5hp','6');
INSERT INTO "generator_load_capacities" VALUES(370,41,'Motor','2hp','4');
INSERT INTO "generator_load_capacities" VALUES(371,41,'Motor','2.5hp','2');
INSERT INTO "generator_load_capacities" VALUES(372,41,'Motor','3hp','2');
INSERT INTO "generator_load_capacities" VALUES(373,42,'Aircon','1hp','12 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(374,42,'Aircon','1.5hp','8 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(375,42,'Aircon','2hp','6 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(376,42,'Aircon','2.5hp','4 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(377,42,'Aircon','3hp','3 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(378,42,'Motor','1hp','9 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(379,42,'Motor','1.5hp','6 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(380,42,'Motor','2hp','4 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(381,42,'Motor','2.5hp','3 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(382,42,'Motor','3hp','2 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(383,43,'Aircon','1hp','35 + လိုက်တင် + ကွန်ပျူတာ + ရေတင်');
INSERT INTO "generator_load_capacities" VALUES(384,43,'Aircon','1.5hp','24 + လိုက်တင် + ကွန်ပျူတာ + ရေတင်');
INSERT INTO "generator_load_capacities" VALUES(385,43,'Aircon','2hp','18 + လိုက်တင် + ကွန်ပျူတာ + ရေတင်');
INSERT INTO "generator_load_capacities" VALUES(386,43,'Aircon','2.5hp','12 + လိုက်တင် + ကွန်ပျူတာ + ရေတင်');
INSERT INTO "generator_load_capacities" VALUES(387,43,'Aircon','3hp','9 + လိုက်တင် + ကွန်ပျူတာ + ရေတင်');
INSERT INTO "generator_load_capacities" VALUES(388,43,'Motor','1hp','24 + လိုက်တင်');
INSERT INTO "generator_load_capacities" VALUES(389,43,'Motor','1.5hp','16 + လိုက်တင်');
INSERT INTO "generator_load_capacities" VALUES(390,43,'Motor','2hp','13 + လိုက်တင်');
INSERT INTO "generator_load_capacities" VALUES(391,43,'Motor','2.5hp','10 + လိုက်တင်');
INSERT INTO "generator_load_capacities" VALUES(392,43,'Motor','3hp','8 + လိုက်တင်');
INSERT INTO "generator_load_capacities" VALUES(393,44,'Aircon','1hp','6 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(394,44,'Aircon','1.5hp','4 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(395,44,'Aircon','2hp','2 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(396,44,'Aircon','2.5hp','1 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(397,44,'Aircon','3hp','1 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(398,44,'Motor','1hp','5 + Lighting + Other');
INSERT INTO "generator_load_capacities" VALUES(399,44,'Motor','1.5hp','3 + Lighting + Other');
INSERT INTO "generator_load_capacities" VALUES(400,44,'Motor','2hp','3 + Lighting + Other');
INSERT INTO "generator_load_capacities" VALUES(401,44,'Motor','2.5hp','2 + Lighting + Other');
INSERT INTO "generator_load_capacities" VALUES(402,44,'Motor','3hp','2 + Lighting + Other');
INSERT INTO "generator_load_capacities" VALUES(403,46,'Aircon','1hp','1');
INSERT INTO "generator_load_capacities" VALUES(404,46,'Aircon','1.5hp','1');
INSERT INTO "generator_load_capacities" VALUES(405,46,'Aircon','2hp','1');
INSERT INTO "generator_load_capacities" VALUES(406,46,'Motor','1hp','1');
INSERT INTO "generator_load_capacities" VALUES(407,46,'Motor','1.5hp','1');
INSERT INTO "generator_load_capacities" VALUES(408,46,'Motor','2hp','1');
INSERT INTO "generator_load_capacities" VALUES(409,47,'Aircon','1hp','7');
INSERT INTO "generator_load_capacities" VALUES(410,47,'Aircon','1.5hp','4 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(411,47,'Aircon','2hp','3 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(412,47,'Aircon','2.5hp','2 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(413,47,'Aircon','3hp','1 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(414,47,'Motor','1hp','4 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(415,47,'Motor','1.5hp','3');
INSERT INTO "generator_load_capacities" VALUES(416,47,'Motor','2hp','2 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(417,47,'Motor','2.5hp','2 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(418,47,'Motor','3hp','1 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(419,48,'Aircon','1hp','4');
INSERT INTO "generator_load_capacities" VALUES(420,48,'Aircon','1.5hp','2');
INSERT INTO "generator_load_capacities" VALUES(421,48,'Aircon','2hp','1');
INSERT INTO "generator_load_capacities" VALUES(422,48,'Aircon','2.5hp','1');
INSERT INTO "generator_load_capacities" VALUES(423,48,'Motor','1hp','4');
INSERT INTO "generator_load_capacities" VALUES(424,48,'Motor','1.5hp','2');
INSERT INTO "generator_load_capacities" VALUES(425,48,'Motor','2hp','1');
INSERT INTO "generator_load_capacities" VALUES(426,48,'Motor','2.5hp','1');
INSERT INTO "generator_load_capacities" VALUES(427,49,'Aircon','1hp','4');
INSERT INTO "generator_load_capacities" VALUES(428,49,'Aircon','1.5hp','2');
INSERT INTO "generator_load_capacities" VALUES(429,49,'Aircon','2hp','1');
INSERT INTO "generator_load_capacities" VALUES(430,49,'Aircon','2.5hp','1');
INSERT INTO "generator_load_capacities" VALUES(431,49,'Motor','1hp','4');
INSERT INTO "generator_load_capacities" VALUES(432,49,'Motor','1.5hp','2');
INSERT INTO "generator_load_capacities" VALUES(433,49,'Motor','2hp','1');
INSERT INTO "generator_load_capacities" VALUES(434,49,'Motor','2.5hp','1');
INSERT INTO "generator_load_capacities" VALUES(435,50,'Aircon','1hp','9');
INSERT INTO "generator_load_capacities" VALUES(436,50,'Aircon','1.5hp','6');
INSERT INTO "generator_load_capacities" VALUES(437,50,'Aircon','2hp','4');
INSERT INTO "generator_load_capacities" VALUES(438,50,'Aircon','2.5hp','2 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(439,50,'Aircon','3hp','1 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(440,50,'Motor','1hp','7');
INSERT INTO "generator_load_capacities" VALUES(441,50,'Motor','1.5hp','4');
INSERT INTO "generator_load_capacities" VALUES(442,50,'Motor','2hp','3');
INSERT INTO "generator_load_capacities" VALUES(443,50,'Motor','2.5hp','2 + Lighting');
INSERT INTO "generator_load_capacities" VALUES(444,50,'Motor','3hp','1 + Lighting');
CREATE TABLE generators (
    id                  INTEGER PRIMARY KEY AUTOINCREMENT,
    source_file         TEXT NOT NULL UNIQUE,
    kzm_no              TEXT,
    inspection_date     TEXT,
    summary_bar         TEXT,
    -- Generator
    gen_brand           TEXT,
    gen_country_make    TEXT,
    gen_model           TEXT,
    gen_serial_no       TEXT,
    -- Engine
    eng_brand           TEXT,
    eng_country_make    TEXT,
    eng_model           TEXT,
    eng_serial_no       TEXT,
    eng_cylinder        TEXT,
    eng_governor_type   TEXT,
    eng_horse_power     TEXT,
    eng_rpm             TEXT,
    eng_aspiration      TEXT,
    eng_cooling_system  TEXT,
    -- Alternator
    alt_brand           TEXT,
    alt_country_make    TEXT,
    alt_model           TEXT,
    alt_serial_no       TEXT,
    alt_type            TEXT,
    phase_type          TEXT,
    rated_kva           TEXT,
    rated_kw            TEXT,
    rated_current       TEXT,
    frequency           TEXT,
    power_factor        TEXT,
    -- Specs / Extra
    fuel_tank_capacity  TEXT,
    fuel_consumption    TEXT,
    running_hours       TEXT,
    price               TEXT,
    dimension           TEXT,
    weight              TEXT,
    sound_level         TEXT,
    -- Control Panel
    ctrl_start_up_type  TEXT,
    ctrl_brand          TEXT,
    ctrl_country_make   TEXT,
    ctrl_model          TEXT,
    ctrl_supply_voltage TEXT,
    -- Load capacities (Aircon & Motor)
    aircon_1hp          TEXT,
    aircon_1_5hp        TEXT,
    aircon_2hp          TEXT,
    aircon_2_5hp        TEXT,
    aircon_3hp          TEXT,
    motor_1hp           TEXT,
    motor_1_5hp         TEXT,
    motor_2hp           TEXT,
    motor_2_5hp         TEXT,
    motor_3hp           TEXT,
    appliances          TEXT,
    has_photo           INTEGER NOT NULL DEFAULT 0,
    created_at          TEXT NOT NULL DEFAULT (datetime('now', 'localtime'))
);
INSERT INTO "generators" VALUES(1,'AKTIO_3kVA_KZM275_Generator_Spec.xlsx','275',NULL,'Unit: AKTIO 3 KVA (Yanmar) | Single','AKTIO','Japan','-','-','Yanmar','Japan','-','-','1 Cylinder','MFI','8 hp','3000 r.p.m','Normally Aspirated','Air Cool','Japan - 2 Pole Generator','Japan','-','-','Brushless (Carbon)','Single','3 KVA','3 KW','15 A','50 Hz','1 P.F','15 L','1.5 L/hr','-','-','2''4" x 1''8" x 2''4"','0.3 ton','70 dB(A)','Key Start','Japan','Japan','Japan','12 V - DC','1','1','1','-','-','1','1','1','-','-','Aircon, Motor, TV, Dryer, WiFi, Computer',1,'2026-12-22 10:38:04');
INSERT INTO "generators" VALUES(2,'ANYON_45kVA_KZM611_Generator_Spec.xlsx','611',NULL,'Unit: ANYON 45kVA (AY33B / Cummins 4BT3.9-G2) | 3 Phase','ANYON','China','AY33B','8102588','Cummins','China','4BT 3.9-G2','87122423','4 Cylinder','MFI with Actuator','48 hp','1500 r.p.m','Turbocharged','Water Cool','Synchronous Generator','China','GM-32-4','284/5','Brushless','3 Phase','45 KVA','30 KW','40 A','50 Hz','0.8 P.F','200 L','6 L/hr at 75% Load','-','-','6''2" x 3''2" x 3''9"','1.5 ton','-','Controller Start','Smart Gen','China','HGM 6110N','24 V - DC','22 + Lighting','14 + Lighting','10 + Lighting','7 + Lighting','4 + Lighting','15 + Lighting','9 + Lighting','6 + Lighting','4 + Lighting','2 + Lighting','အသေးစား လုပ်ငန်း ၊ စားသောက်ဆိုင် ၊ တည်းခိုခန်း ၊ အိမ်သုံး ၊ ရုံးသုံး ၊ Aircon , Motor , Refrigerator , Air - Water Cooler , ဒယ်နီ ၊ ပေါင်းအိုး ၊ Compressor ၊ ဝရိန်',1,'2026-12-22 10:38:05');
INSERT INTO "generators" VALUES(3,'Airman_25kVA_KZM598_Generator_Spec.xlsx','598',NULL,'Unit: Airman 25 KVA (SDG-25AS-2002 | ISUZU 4LE1) | Single','Airman','Japan','SDG-25AS-2002','1203A 10386','ISUZU','Japan','4LE1','-','4 Cylinder','MFI','33 hp','1500 r.p.m','Normally Aspirated','Water Cool','Brushless Alternator','England','BC 1848','119990','Brushless','Single','25 KVA','20 KW','40 A','50 Hz','0.8 P.F','70 L','3 L/hr at 70% Load','5020.9','-','5''2" x 2''8" x 3''7"','880 kg','62 dB(A)','Key Start','Japan','Japan','Japan','12 V - DC','6','3','2','2','1','5','3','2','2','1','အိမ်သုံး ၊ ရုံးသုံး ၊ လုပ်ငန်းသုံး ၊ အလှပြင်ဆိုင် ၊ ဆောက်လုပ်ရေး ၊ ဆေးခန်း ၊ စားသောက်ဆိုင် ၊ ဆေးဆိုင် ၊ Aircon, Motor, Fan, Water-Air Cooler, ပေါင်းအိုး ၊ အပူမီး ၊ ရေခဲသေတ္တာ ၊ မီးပူ ၊ ရေနွေးအိုး',1,'2026-12-22 10:38:05');
INSERT INTO "generators" VALUES(4,'Ascot_20kVA_KZM909_Generator_Spec.xlsx','909',NULL,'Unit: Ascot 20 KVA (F3M 2011 | DEUTZ F3M 2011) | 3 Phase','Ascot','Italy','F3M 2011','-','DEUTZ','Germany','F3M 2011','11794706','-','-','29 hp','1500 r.p.m','Normally Aspirated','Oil Cool','MeccAlte','Italy','ECP-28 M4','1796053','Brushless','3 Phase','20 KVA','16 KW','20 A','50 Hz','0.8 P.F','200 L','3 L/hr','-','-','7''2" x 3''2" x 5''10"','0.8 ton','65 dB(A)','Controller Start','UK DSE','UK','DSE 7320','12 V - DC','10','8','6','4','2','8','6','4','2','2','Aircon, Motor, Compressor, Dryer, Refrigerator, Water-Air Cooler, ဝရိန် ၊ လေဖြည့် ၊ ဒယ်နီ ၊ အိမ်သုံး ၊ လုပ်ငန်းသုံး ၊ စားသောက်ဆိုင် ၊ အလှပြင်ဆိုင် ၊ ကုန်စုံဆိုင်',1,'2026-12-22 10:38:05');
INSERT INTO "generators" VALUES(5,'Cummins_20kVA_Generator_Spec.xlsx','638','28.11.2026','Date: 28.11.2026 | Unit: Cummins 20kVA (X2.5-G2) | Single / 3 Phase','Cummins','India','-','F92566','Cummins','India','X2.5-G2','F92566','3 Cylinder','MFI','25 hp','1500 r.p.m','Normally Aspirated','Water Cool','Stamford','UK','PI044G1','341351','Brushless','Single (or) 3 Phase','20 KVA','16 KW','60 A','50 Hz','0.8 P.F','50 L','2 L/h','-','-','6''11" x 3''1" x 3''11"','0.8 ton','75 dB(A)','Controller','DSE 4520','UK','DSE 4520','12 V - DC','12','8','6','4','3','9','6','4','3','2','အသေးစား လုပ်ငန်းသုံး ၊ အိမ်သုံး ၊ ရုံးသုံး ၊ ဆိုင်သုံး ၊ Guest House ၊ Aircon , Air Cooler , Water Cooler , ဒယ်နီ ၊ ပေါင်းအိုး',1,'2026-12-22 10:38:05');
INSERT INTO "generators" VALUES(6,'Cummins_20kVA_KZM638_Generator_Spec.xlsx','638','22.12.2026','Date: 22.12.2026 | Unit: Cummins 20 KVA (Cummins X2.5-G2) | 3 Phase','Cummins','India','-','-','Cummins','India','X2.5-G2','F92566','3 Cylinder','MFI','25 hp','1500 r.p.m','-','-','Stamford','UK','PI044G1','341351','Brushless','3 Phase','20 KVA','16 KW','54 A (18 A)','50 Hz','0.8 P.F','50 L','3 L/hr at 70% Load','-','-','6''11" x 3''1" x 3''11"','0.8 ton','75 dB(A)','Controller','DSE','UK','DSE 4520','12 V - DC','8','6','4','2','2','8','6','4','2','2','Aircon, Motor, Compressor, Water - Air Cooler, Dryer, ဒယ်နီ ၊ ပေါင်းအိုး ၊ မီးပူ ၊ Refrigerator, Solar Charging ၊ ရေနွေးအိုး ၊ ဝရိန်',1,'2026-12-22 10:38:05');
INSERT INTO "generators" VALUES(7,'Cummins_20kVA_KZM656_Generator_Spec.xlsx','656','22.12.2026','Date: 22.12.2026 | Unit: Cummins 20 KVA (Cummins X2.5-G2) | Single','Cummins','India','-','-','Cummins','India','X2.5-G2','A048L625-FG0370','3 Cylinder','MFI','25 hp','1500 r.p.m','Normally Aspirated','Water Cool','Stamford','UK','PI044G1','G14I428083','Brushless','Single','20 KVA','16 KW','50 A','50 Hz','0.8 P.F','50 L','2.5 L/hr','-','-','6''11" x 3''1" x 3''11"','0.8 ton','70 dB(A)','Controller Start','India PSO 500','India','PSO 500','12 V - DC','12 - 8','8 - 6','6 - 4','4 - 2','3 - 2','9 - 7','6 - 5','4 - 3','3 - 2','2 - 2','-',1,'2026-12-22 10:38:05');
INSERT INTO "generators" VALUES(8,'Cummins_20kVA_KZM661_Generator_Spec.xlsx','661','22.12.2026','Date: 22.12.2026 | Unit: Cummins 20 KVA (Cummins X2.5-G2) | 3 Phase','Cummins','India','-','-','Cummins','India','X2.5-G2','-','3 Cylinder','MFI','25 hp','1500 r.p.m','Normally Aspirated','Water Cool','Stamford','UK','PI044G1','-','Brushless','3 Phase','20 KVA','16 KW','18 A','50 Hz','0.8 P.F','50 L','2.5 L/hr','-','-','6''11" x 3''1" x 3''11"','0.8 ton','65 dB(A)','Controller Start','Cummins','India','PSO 500','12 V - DC','8','6','4','2','2','8','6','4','2','2','Aircon, Motor, Compressor, Refrigerator, Welding, Air Cooler, Water Cooler, Solar Charging, Dryer, ဒယ်နီ ၊ ပေါင်းအိုး ၊ မီးပူ ၊ ရေနွေးအိုး',1,'2026-12-22 10:38:05');
INSERT INTO "generators" VALUES(9,'Cummins_20kVA_KZM662_Generator_Spec.xlsx','662','22.12.2026','Date: 22.12.2026 | Unit: Cummins 20 KVA (Cummins X2.5-G2) | 3 Phase','Cummins','India','-','-','Cummins','India','X2.5-G2','F93477','3 Cylinder','MFI','25 hp','1500 r.p.m','Normally Aspirated','Water Cool','Stamford','UK','PI044G1 (S0L2-G1)','A82Q694949','Brushless','3 Phase','20 KVA','16 KW','18 A','50 Hz','0.8 P.F','-','-','-','-','6''11" x 3''1" x 3''11"','0.8 ton','67 dB(A)','Controller Start','DEIF','Denmark','CGC 400','12 V - DC','8','6','4','2','2','8','6','4','2','2','Motor, Aircon, Compressor, Dryer, Refrigerator, Air Cooler, Water Cooler, ဒယ်နီ ၊ ပေါင်းအိုး ၊ Welding, Solar Charging, မီးပူ ၊ ရေနွေးအိုး',1,'2026-12-22 10:38:06');
INSERT INTO "generators" VALUES(10,'Cummins_20kVA_KZM663_Generator_Spec.xlsx','663','22.12.2026','Date: 22.12.2026 | Unit: Cummins 20 KVA (Cummins X2.5-G2) | 3 Phase','Cummins','India','-','-','Cummins','India','X2.5-G2','G24454','3 Cylinder','MFI','25 hp','1500 r.p.m','Normally Aspirated','Water Cool','Stamford','UK','PI044G1','G14H341357','Brushless','3 Phase','20 KVA','16 KW','18 A','50 Hz','0.8 P.F','50 L','2.5 L/hr','-','-','6''11" x 3''1" x 3''11"','0.8 ton','65 dB(A)','Controller Start','Cummins','India','PSO 500','12 V - DC','8','6','4','2','2','8','6','4','2','2','Aircon, Motor, Compressor, Refrigerator, Welding, Air Cooler, Water Cooler, Solar Charging, Dryer, ဒယ်နီ ၊ ပေါင်းအိုး ၊ မီးပူ ၊ ရေနွေးအိုး',1,'2026-12-22 10:38:06');
INSERT INTO "generators" VALUES(11,'Cummins_20kVA_KZM696_Generator_Spec.xlsx','696','22.12.2026','Date: 22.12.2026 | Unit: Cummins 20 KVA (Cummins X2.5-G2) | Single','Cummins','India','-','-','Cummins','India','X2.5-G2','G06584','3 Cylinder','MFI','25 hp','1500 r.p.m','Normally Aspirated','Water Cool','Stamford','UK','PI044G1','G14G317725','Brushless','Single','20 KVA','16 KW','50 A','50 Hz','0.8 P.F','50 L','3 L/hr','-','-','6''11" x 3''1" x 3''11"','0.8 ton','75 dB(A)','Controller Start','PSO 500, Cummins','India / Denmark','PSO 500 / CGC 400','12 V - DC','8','6','4','2','2','8','6','4','2','2','Aircon, Motor, Compressor, Dryer, Refrigerator, Water - Air Cooler, Welding ၊ အိမ်သုံး ၊ လုပ်ငန်းသုံး ၊ စက်ရုံသုံး ၊ အလှပြင်ဆိုင် ၊ စားသောက်ဆိုင် ၊ ဆောက်လုပ်ရေး',1,'2026-12-22 10:38:06');
INSERT INTO "generators" VALUES(12,'Cummins_20kVA_KZM705_Generator_Spec.xlsx','705','22.12.2026','Date: 22.12.2026 | Unit: Cummins 20 KVA (Cummins X2.5-G2) | 3 Phase','Cummins','India','-','-','Cummins','India','X2.5-G2','F81612','3 Cylinder','MFI','25 hp','1500 r.p.m','Normally Aspirated','Water Cool','Stamford','UK','PI044G1','317916','Brushless','3 Phase','20 KVA','16 KW','18 A','50 Hz','0.8 P.F','50 L','2.5 L/hr','-','-','6''11" x 3''1" x 3''11"','0.8 ton','75 dB(A)','Controller Start','Cummins','India','PSO 500','12 V - DC','8','6','4','2','2','8','6','4','2','2','Aircon, Motor, Compressor, Dryer, Refrigerator, Water - Air Cooler ၊ အိမ်သုံး ၊ လုပ်ငန်းသုံး ၊ စက်ရုံသုံး ၊ အလှပြင်ဆိုင် ၊ စားသောက်ဆိုင် ၊ ဆောက်လုပ်ရေး',1,'2026-12-22 10:38:06');
INSERT INTO "generators" VALUES(13,'Cummins_Generator_Spec.xlsx','645','28.11.2026','Date: 28.11.2026 | Unit: Cummins 100kVA (6BT 5.9-G2) | 3 Phase','Cummins','China','6BT','-','Cummins','China','6BT 5.9-G2','78339582','6 Cylinder','MFI with Actuator','115 hp','1500 r.p.m','Turbocharge','Water Cool','MAGNA PLUS','China','MP-80-4','160255','Brushless','3 Phase','100 KVA','80 KW','144 A','50 Hz','0.8 P.F','300 L','22 L/h','-','-','9''4" x 3''5" x 5''3"','2.3 ton','75 dB(A)','Controller Start','Intelilite','Czech','MRS-10','24 V - DC','60','40 + Lighting','30 + Lighting','24 + Lighting','20 + Lighting','46','30 + Lighting','23 + Lighting','18 + Lighting','15 + Lighting','စက်ရုံသုံး ၊ အသေးစား လုပ်ငန်းသုံး ၊ ဟော်တယ်သုံး ၊ စားသောက်ဆိုင်သုံး ၊ ဆေးရုံ ၊ ရုံးသုံး',1,'2026-12-22 10:38:06');
INSERT INTO "generators" VALUES(14,'Denyo - 45LS.xlsx',NULL,'01.11.2026','Date: 01.11.2026 | Unit: Denyo 45kVA (Kubota V-3600-T)','Denyo - 45LS','Japan','DCA 45 LS B2;','3952973 ; 2021','Kubota','Japan','V - 3600 - T','2J50 322','4 Cylinder','MFI','-','1500 R.P.M','Turbo',NULL,'Brushless - Original','Japan - Viten','DB - 0501 KU','V06 7051','Brushless','3 Phase','45 KVA','40 KW','50 A','50 Hz','0.8 P.F','100 L','7 L/h at 75% Load','5618 Hr','-','1850 x 880 x 1250 mm','935 KG - 100% ရီဒီး','57 - 60 dB','Key Start','Key','Japan','-','12V DC','27 လုံး','18 လုံး','13 လုံး','10 လုံး','8 လုံး','17 + လုံး','12 + လုံး','9 + လုံး','7 + လုံး','5 + လုံး','Aircon, Motor, Fan, Compressor, ရေပူ၊ ရေအေးစက် ၊ ရေတင်မော်တာ ၊ လျှပ်စစ်မီး ၊ ဓာတ်လှေကား ၊ Hotel သုံး ၊ လုပ်ငန်းသုံး ၊ အိမ်သုံး ၊ ရုံးသုံး ၊ စားသောက်ဆိုင် ၊ စက်မှုဇုန်သုံး',1,'2026-12-22 10:38:06');
INSERT INTO "generators" VALUES(15,'Denyo_25kVA_KZM958_Generator_Spec.xlsx','958',NULL,'Unit: Denyo 25kVA (DCA-25ESK-DA | Kubota V2203) | 3 Phase','Denyo','Japan','DCA-25ESK-DA','1014747','Kubota','Japan','V2203','-','4 Cylinder','MFI','33 hp','1500 r.p.m','Normally Aspirated','Water Cool','Denyo AC Generator','Japan','DF-0270K','14767','Brushless','3 Phase','25 KVA','20 KW','25 A','50 Hz','0.8 P.F','62 L','3.9 L/hr','-','-','5'' x 2''1" x 3''','0.6 ton','61 dB(A)','Key Start','Japan','Japan','Japan','12 V - DC','15','10','7','5','3','11','7','5','3','2','အိမ်သုံး ၊ ရုံးသုံး ၊ အသေးစားလုပ်ငန်းသုံး ၊ အလှပြင်ဆိုင် ၊ ဆောက်လုပ်ရေး ၊ ဝရိန် ၊ စားသောက်ဆိုင် ၊ တည်းခိုခန်း ၊ Aircon , Motor , Fan , Water - Air Cooler , ဒယ်နီ ၊ ပေါင်းအိုး ၊ Lighting , Compressor',1,'2026-12-22 10:38:06');
INSERT INTO "generators" VALUES(16,'Energy_by_Gesan_10kVA_Generator_Spec.xlsx',NULL,NULL,'Unit: Energy by Gesan 10 KVA (Perkins 403D-11) | Single','Energy by Gesan','UK','-','1','Perkins','UK','403D-11','190363310','3 Cylinder','MFI','13 hp','1500 r.p.m','Normally Aspirated','Water Cool','Leroy Somer','France','40VS1 J6/4','68745025','Brushless','Single','10 KVA','8 KW','20 A','50 Hz','0.8 P.F','40 L','2 L/hr','-','-','5''10" x 2''3" x 3''4"','0.6 ton','70 dB(A)','Controller Start','DSE','UK','DSE 7320','12 V - DC','3','2','1','1','1','2','1','1','1','-','Aircon, Motor, ရေခဲသေတ္တာ ၊ Dryer, Fan, အပူမီး ၊ ပေါင်းအိုး ၊ Water-Air Cooler, Solar အားသွင်း ၊ အိမ်သုံး ၊ ရုံးသုံး ၊ ဆိုင်သုံး ၊ လုပ်ငန်းသုံး ၊ အလှပြင်ဆိုင် ၊ ဆောက်လုပ်ရေးလုပ်ငန်း ၊ ဆေးခန်း ၊ ဆေးဆိုင် ၊ စားသောက်ဆိုင်',1,'2026-12-22 10:38:07');
INSERT INTO "generators" VALUES(17,'FAW_25kVA_Generator_Spec.xlsx','587','29.11.2026','Date: 29.11.2026 | Unit: FAW 25kVA (FAWDE 4DW 91) | Single Phase','FAW','China','-','-','FAWDE','China','4DW 91','-','4 Cylinder','MFI','30 hp','1500 r.p.m','Normally Aspirated','Water Cool','Vigor','China','PI144E','-','Brushless','Single','25 KVA','20 KW','50 A','50 Hz','0.8 P.F','50 L','-','-','-','5''1" x 2''5" x 3''10"','0.8 ton','75 dB(A)','Key Start','China','China','China','12 V - DC','5 လုံး + Lighting','3 + Lighting','2 + Lighting','1 + Lighting','1 + Lighting','4 + Lighting','3 + Lighting','2 + Lighting','2 + Lighting','1 + Lighting','အိမ်သုံး ၊ ရုံးသုံး ၊ အသေးစား လုပ်ငန်းသုံး ၊ စားသောက်ဆိုင် ၊ အလှပြင်ဆိုင် ၊ Aircon , Motor , Compressor , Water Cooler , Air Cooler , ဒယ်နီ ၊ ပေါင်းအိုး ၊ ဝရိန် ၊ ရေခဲသေတ္တာ',1,'2026-12-22 10:38:07');
INSERT INTO "generators" VALUES(18,'FAW_25kVA_KZM588_Generator_Spec.xlsx','588',NULL,'Unit: FAW 25kVA (FAWDE 4DW 91) | Single Phase','FAW','-','-','-','FAWDE','China','4DW 91','-','4 Cylinder','MFI','30 hp','1500 r.p.m','Air Aspirated','Water Cool','Vigor','China','PI144E','-','Brushless','Single','25 KVA','20 KW','50 A','50 Hz','0.8 P.F','50 L','3 L/hr','-','-','5''1" x 2''5" x 3''10"','0.8 ton','75 dB(A)','Key Start','China','China','China','12 V - DC','5 + Lighting','3','2','1','1','4 + Lighting','3 + Lighting','2 + Lighting','2 + Lighting','1 + Lighting','အိမ်သုံး ၊ ရုံးသုံး ၊ အသေးစား လုပ်ငန်းသုံး ၊ စားသောက်ဆိုင် ၊ အလှပြင်ဆိုင် ၊ Aircon , Motor , Water + Air Cooler , ဒယ်နီ ၊ ပေါင်းအိုး ၊ ဝရိန် ၊ ရေခဲသေတ္တာ ၊ Lighting',1,'2026-12-22 10:38:07');
INSERT INTO "generators" VALUES(19,'GB_Power_13kVA_Generator_Spec.xlsx',NULL,NULL,'Unit: GB Power 13 KVA (GB-P-13/S | Perkins 403D 15G) | Single','GB Power','UK','GB-P-13/S','GB 201511018','Perkins','UK','403D 15G','-','3 Cylinder','MFI','-','1500 r.p.m','Normally Aspirated','Water Cool','Stamford','UK','PI 144D','-','Brushless','Single','13 KVA','11 KW','30 A','50 Hz','0.8 P.F','500 L','2 L/hr','-','-','7''6" x 3''4" x 5''3"','1.25 ton','60 dB(A)','Controller Start','DSE','UK','DSE 7320','12 V - DC','4 + Lighting','3','2','2','1','3','2','1','1','1','Motor, Aircon, ရေခဲသေတ္တာ, Water-Air Cooler, ပေါင်းအိုး ၊ ဒယ်နီ, Dryer, Fan, ဝရိန် ၊ ကျောက်စက် ၊ အိမ်သုံး ၊ ဆိုင်သုံး ၊ လုပ်ငန်းသုံး ၊ ရုံးသုံး ၊ ဆေးရုံသုံး',1,'2026-12-22 10:38:07');
INSERT INTO "generators" VALUES(20,'GSP_GP20E_Generator_Spec.xlsx','706',NULL,'Unit: GSP 20kVA (GP20E, 2015 / Perkins 404D-22) | 1 Phase / 3 Phase','GSP','UK','GP20E , 2015','-','Perkins','UK','404D-22','-','4 Cylinder','MFI','20 hp','1500 r.p.m','Normally Aspirated','Water Cool','Mecc Alte','Italy','ECP-28','1796065','Brushless','1 Phase / 3 Phase','20 KVA','16 KW','60 A','50 Hz','0.8 P.F','500 L','3 L/hr','-','-','7''5" x 3'' x 5''8"','1 ton','60 dB(A) - 62 dB(A)','Controller Start','DSE','UK','DSE 7320','12 V - DC','8 + Lighting','5 + Lighting','3 + Lighting','2 + Lighting','2 + Lighting','7 + Lighting','5 + Lighting','3 + Lighting','2 + Lighting','2 + Lighting','အိမ်သုံး ၊ ရုံးသုံး ၊ လုပ်ငန်းသုံး ၊ စားသောက်ဆိုင် ၊ အလှပြင်ဆိုင် ၊ ဝရိန် ၊ Aircon , Motor , Compressor , Water - Air Cooler , ရေခဲသေတ္တာ ၊ ပေါင်းအိုး ၊ ဒယ်နီ',1,'2026-12-22 10:38:07');
INSERT INTO "generators" VALUES(21,'Grupel_13kVA_Consignment_Generator_Spec.xlsx','Consignment',NULL,'Unit: Grupel 13 KVA (2014 | Perkins 403D) | Single','Grupel','UK','2014','-','Perkins','UK','403D','569429','3 Cylinder','MFI','17 hp','1500 r.p.m','Normally Aspirated','Water Cool','Stamford','UK','PI044F1','G14G 273898','Brushless','Single','13 KVA','10 KW','30 A','50 Hz','0.8 P.F','200 L','2.5 L/hr','-','-','5''3" x 2''4" x 4''4"','0.7 ton','75 dB(A)','Controller Start','UK DSE','UK','DSE 4520','12 V - DC','4 + Lighting','3 + Lighting','2 + Lighting','1 + Lighting','1 + Lighting','4 + Lighting','3 + Lighting','2 + Lighting','1 + Lighting','1 + Lighting','-',0,'2026-12-22 10:38:07');
INSERT INTO "generators" VALUES(22,'Honda_8.5kVA_KZM561_Generator_Spec.xlsx','561',NULL,'Unit: Honda 8.5 KVA (EKB 11000 | Honda GX 630) | Single','Honda','Japan','EKB 11000','-','Honda','Japan','GX 630','-','2 Cylinder','Carburator','14 hp','3000 r.p.m','Normally Aspirated','Air Cool','Linz','-','-','-','Brushless','Single','8.5 KVA','8.5 KW','20 A','50 Hz','1 P.F','30 L','2 L/hr','-','-','3'' x 2'' x 3''2"','0.3 ton','62 dB(A)','Controller Start','Turkey EMKO','Turkey','-','12 V - DC','2','1','1','-','-','2','1','1','-','-','Aircon, Motor, Compressor, ဝရိန် ၊ ကျောက်စက် ၊ Dryer, ဒယ်နီ ၊ ပေါင်းအိုး ၊ အသေးစားလုပ်ငန်း ၊ အိမ်သုံး ၊ ဆိုင်သုံး',1,'2026-12-22 10:38:07');
INSERT INTO "generators" VALUES(23,'ISUZU_25kVA_KZM374_Generator_Spec.xlsx','374',NULL,'Unit: ISUZU 25 KVA (ISUZU 4JB1) | Single / 3 Phase','ISUZU','China','-','-','ISUZU','China','4JB1','A00201','4 Cylinder','MFI with Actuator','35 hp','1500 r.p.m','Normally Aspirated','Water Cool','SPARKS','China','SPG 191F','Q131646','Brushless','Single / 3 Phase','25 KVA','20 KW','70 A','50 Hz','1 P.F','80 L','3 L/hr','-','-','-','-','-','Controller Start','InteliLite AMF 25','Czech','AMF 25','12 V - DC','13','10','8','6','3','10','8','6','3','3','Aircon, Motor, Compressor, Refrigerator, Dryer, Water Cooler, Air Cooler, Welding ၊ အိမ်သုံး ၊ ရုံးသုံး ၊ လုပ်ငန်းသုံး ၊ ဟိုတယ်သုံး ၊ စာသင်ခန်းသုံး ၊ ဆောက်လုပ်ရေးသုံး ၊ ဆေးရုံ ၊ ဆေးခန်း ၊ ဓာတ်လှေကား ၊ ရေခဲစက် ၊ ဆိုလာအားသွင်း',0,'2026-12-22 10:38:08');
INSERT INTO "generators" VALUES(24,'ISUZU_Power_25kVA_KZM236_Generator_Spec.xlsx','236',NULL,'Unit: ISUZU Power 25 KVA (GFS-25 | ISUZU 4JB1) | 3 Phase','ISUZU Power','China','GFS-25','1012414','ISUZU','China','4JB1','A27832','4 Cylinder','MFI','33 hp','1500 r.p.m','Normally Aspirated','Water Cool','Vigor','China','YHG 25','1025352','Brushless','3 Phase','25 KVA','20 KW','25 A','50 Hz','0.8 P.F','60 L','2.8 L/hr','-','-','5''9" x 2''5" x 3''4"','0.8 ton','70 dB(A)','Controller Start','China SmartGen','China','HGM 170 HC','-','10','8','6','4','3','9','7','5','3','2','Aircon, Motor, ရေခဲသေတ္တာ ၊ ဝရိန် ၊ ကျောက်စက် ၊ Dryer, Compressor, အပူမီး ၊ ပေါင်းအိုး ၊ ရေနွေးအိုး ၊ Air-Water Cooler ၊ လုပ်ငန်းသုံး ၊ အိမ်သုံး ၊ ရုံးသုံး ၊ အလှပြင်ဆိုင် ၊ အပ်ချုပ်ဆိုင်',0,'2026-12-22 10:38:08');
INSERT INTO "generators" VALUES(25,'ISUZU_Power_27.5kVA_KZM374_Generator_Spec.xlsx','374',NULL,'Unit: ISUZU Power 27.5kVA (4BJ1) | 3 Phase','ISUZU Power','China','-','A00201','ISUZU','China','4BJ1','-','4 Cylinder','MFI with Actuator','-','1500 r.p.m','Normally Aspirated','Water Cool','SPARKS','China','SPG 141F','Q131646','Brushless','3 Phase','27.5 KVA','22 KW','25 A','50 Hz','0.8 P.F','65 L','5 L/hr at 75% Load','-','-','6''4" x 3'' x 3''8"','630 kg','70 dB(A)','Controller Start','InteliLite','Czech','AMF-25','12 V - DC','14 + Lighting','9 + Lighting','7 + Lighting','5 + Lighting','3 + Lighting','10 + Lighting','7 + Lighting','5 + Lighting','3 + Lighting','2 + Lighting','စက်ရုံသုံး ၊ အိမ်သုံး ၊ ရုံးသုံး ၊ လုပ်ငန်းသုံး ၊ အလှပြင်ဆိုင် ၊ စားသောက်ဆိုင် ၊ Motor , Aircon , ရေခဲသေတ္တာ ၊ Water - Air Cooler , ဒယ်နီ ၊ ပေါင်းအိုး ၊ ဝရိန်',0,'2026-12-22 10:38:08');
INSERT INTO "generators" VALUES(26,'Japan_3kW_KZM470_Generator_Spec.xlsx','470',NULL,'Unit: Japan - 3kW DG 3 KVA (Robin Engine DY27-20) | -','Japan - 3kW DG','Japan','-','-','Robin Engine','Japan','DY27-20','-','1 Cylinder','MFI','-','3000 r.p.m','Normally Aspirated','Air Cool','-','Japan','-','-','-','-','3 KVA','3 KW','15 A','50 Hz','1 P.F','15 L','1.5 L/hr','-','-','2''9" x 1''11" x 2''3"','0.3 ton','65 dB(A)','Key Start','Japan','Japan','Japan','12 V - DC','1','1','1','-','-','1','1','1','-','-','Aircon, Motor, Dryer, TV, WiFi, Computer',0,'2026-12-22 10:38:08');
INSERT INTO "generators" VALUES(27,'Kaina_Power_20kVA_KZM890_Generator_Spec.xlsx','890',NULL,'Unit: Kaina Power 20 KVA (KD-25P (2023) | FAWDE 4DW91-29D) | Single','Kaina Power','China','KD-25P (2023)','-','FAWDE','China','4DW91-29D','E0626010','4 Cylinder','MFI','21 kW','1500 r.p.m','Normally Aspirated','Water Cool','Vigor Alternator','China','DG184F','ISO 8520-3','Brushless','Single','20 KVA','16 KW','60 A','50 Hz','0.8 P.F','60 L','3.5 L/hr at 70% load','-','-','5''2" x 2''5" x 3''5"','0.8 ton','68 dB(A)','Controller Start','China SmartGen','China','HGM','12 V - DC','8','6','4','2','2','6','4','3','2','2','Aircon, Motor, ရေခဲသေတ္တာ ၊ ဒယ်နီ ၊ လေဖြည့် ၊ ဝရိန် ၊ ကျောက်စက် ၊ ပန်ကာ ၊ အဝတ်လျှော်စက် ၊ Water-Air Cooler ၊ အိမ်သုံး ၊ ရုံးသုံး ၊ လုပ်ငန်းသုံး ၊ အလှပြင်ဆိုင် ၊ စားသောက်ဆိုင် ၊ ဆံပင်ညှပ်ဆိုင်',0,'2026-12-22 10:38:08');
INSERT INTO "generators" VALUES(28,'Kibii_Generator_Spec.xlsx','335','22.11.2026','Date: 22.11.2026 | Unit: Kibii 10kVA (Kubota V1505 Engine) | Single Phase','Kibii','Japan','EX 13 KIE','-','Kubota','Japan','V 1505','1HS 9674','4 Cylinder','MFI','17 hp','1500 R.P.M','Naturally Aspirated','Water cool','Sincro','Japan','SK 160 SA1','-','Brushless','Single','10 KVA','10 KW','30 A','50 Hz','1.0 P.F','40 L','2 L/hr','-','-','5.2 x 2.3 x 3.6 Feet','495 kg','55 - 60 dB','Controller','DSE 7320','UK','DSE 7320','12V - DC','6 + Lighting','4 + Lighting','2 + Lighting','2 + Lighting','1 လုံး','4 + Lighting + Other','3 + Lighting + Other','2 + Lighting + Other','2 + Lighting + Other','1 + Lighting + Other','Aircon , Motor , Dryer , Water cooler , Air cooler , Refrigerator , ဒယ်အိုး ၊ Audio ၊ ရေတင်မော်တာ ၊ ပန်ကာ ၊ အိမ်သုံး ၊ ဆိုင်သုံး ၊ ရုံးသုံး ၊ အလှပြင်ဆိုင်သုံး',1,'2026-12-22 10:38:08');
INSERT INTO "generators" VALUES(29,'Kohler_KD66_Generator_Spec.xlsx','666','28.11.2026','Date: 28.11.2026 | Unit: KOHLER 60kVA (KD66 / John Deere 4045TF120) | 3 Phase','KOHLER','French','KD66','GC1105130','John Deere','French','4045TF120','74289','4 Cylinder','MFI C','94 hp','1500 r.p.m','Turbocharged','Water Cool','KOHLER','French','4P8X','59948','Brushless','3 Phase','60 KVA','48 KW','90 A','50 Hz','0.8 P.F','180 L','12 L/hr at 75% Load','-','-','7''7" x 3''6" x 5''7"','1.6 ton','66 dB at 7m','Controller Start','DEC 1000','French','DEC 1000','12 V - DC','54','36','27','21','18','41','27','20','16','13','စက်ရုံသုံး ၊ လုပ်ငန်းသုံး ၊ ဟော်တယ် ၊ တည်းခိုခန်း ၊ ဖျော်ဖြေရေးသုံး ၊ အလှပြင်ဆိုင် ၊ စားသောက်ဆိုင် ၊ Aircon , Motor , Water Cooler , Air Cooler , ဒယ်နီ ၊ ပေါင်းအိုး',1,'2026-12-22 10:38:09');
INSERT INTO "generators" VALUES(30,'LEEGA_25kVA_KZM818_Generator_Spec.xlsx','818',NULL,'Unit: LEEGA 25 KVA (LG 27JBS | FOTON 4JB1) | 3 Phase','LEEGA','-','LG 27JBS','-','FOTON','China','4JB1','G017333','4 Cylinder','MFI','33 hp','1500 r.p.m','Normally Aspirated','Water Cool','LEEGA','China','LA-220','16050020','Brushless','3 Phase','25 KVA','20 KW','25 A','50 Hz','0.8 P.F','90 L','-','-','-','7'' x 3'' x 4''2"','1 ton','70 dB(A)','Controller Start','DSE','UK','DSE 6020','12 V - DC','12 + Lighting','6 + Lighting','4 + Lighting','2 + Lighting','2 + Lighting','8','6','4','2','1','Aircon, Motor, Refrigerator, Water - Air Cooler, ပေါင်းအိုး ၊ ဒယ်နီ ၊ Dryer, Fan, ဝရိန် ၊ ကျောက်စက် ၊ လုပ်ငန်းသုံး ၊ အိမ်သုံး ၊ ဆိုင်သုံး ၊ ရုံးသုံး ၊ ဆေးရုံ-ခန်း',1,'2026-12-22 10:38:09');
INSERT INTO "generators" VALUES(31,'Local_DG_10kVA_JiangDong_Generator_Spec.xlsx','Local DG',NULL,'Unit: Local DG 10 KVA (Jiang Dong) | Single','Local DG','Myanmar','-','-','Jiang Dong','-','-','-','1 Cylinder','MFI','18 hp','1500 r.p.m','Normally Aspirated','Water Cool','Min Dong','-','-','-','Carbon','Single','10 KVA','10 KW','30 A','50 Hz','1 P.F','50 L','2 L/hr','-','-','-','0.7 ton','75 dB(A)','Key Start','-','-','-','12 V - DC','4','2','2','1','1','3','2','1','1','-','-',0,'2026-12-22 10:38:09');
INSERT INTO "generators" VALUES(32,'Local_DG_20kVA_2C_KZM243_Generator_Spec.xlsx','243',NULL,'Unit: Local DG 20 KVA (2C) | Single','Local DG','Myanmar','-','-','2C','Japan','-','-','4 Cylinder','MFI','30 hp','1500 r.p.m','Normally Aspirated','Water Cool','Min Dong','China','ST-20','-','Carbon','Single','20 KVA','20 KW','60 A','50 Hz','1 P.F','-','-','-','-','6'' x 2''7" x 3''','0.7 ton','78 dB(A)','Key Start','China','China','-','12 V - DC','7','5','3','2','2','6','4','3','2','2','Aircon, Motor, ရေခဲသေတ္တာ ၊ ဒယ်နီ ၊ လေဖြည့် ၊ ဝရိန် ၊ အဝတ်လျှော်စက် ၊ ပန်ကာ ၊ Water-Air Cooler, ကျောက်စက် ၊ အိမ်သုံး ၊ စက်ရုံသုံး ၊ လုပ်ငန်းသုံး ၊ အလှပြင်ဆိုင် ၊ ဆံပင်ညှပ်ဆိုင်',0,'2026-12-22 10:38:09');
INSERT INTO "generators" VALUES(33,'Local_DG_20kVA_2DZ_Generator_Spec.xlsx','Local DG',NULL,'Unit: Local DG 20 KVA (2DZ) | Single','Local DG','Myanmar','-','-','2DZ','-','-','-','4 Cylinder','MFI','30 hp','1500 r.p.m','Normally Aspirated','Water Cool','MinDong','China','ST-20','-','Carbon Type','Single','20 KVA','20 KW','60 A','50 Hz','1 P.F','50 L','-','-','-','5''9" x 2''7" x 3''2"','0.8 ton','72 dB(A)','Key Start','Key - China','China','China','12 V - DC','10 + Lighting','8','6','3','2','8','6','4','2','2','Motor, Aircon, ရေခဲသေတ္တာ ၊ Water - Air Cooler, ထမင်းအိုး ၊ ဒယ်နီ ၊ Fan , တီဗီ ၊ ကျောက်စက် ၊ အိမ်သုံး ၊ ဆိုင်သုံး ၊ လုပ်ငန်းသုံး ၊ ရုံးသုံး ၊ ဆေးရုံ-ခန်း',1,'2026-12-22 10:38:09');
INSERT INTO "generators" VALUES(34,'Local_DG_20kVA_JiangDong_Generator_Spec.xlsx',NULL,NULL,'Unit: Local DG 20 KVA (Jiang Dong) | Single','Local DG','Myanmar','-','-','Jiang Dong','-','-','-','1 Cylinder','MFI','22 hp','1500 r.p.m','Normally Aspirated','Water Cool','ND X15','China','ST-20','-','Carbon','Single','20 KVA','20 KW','60 A','50 Hz','1 P.F','50 L','2 L/hr','-','-','-','0.8 ton','72 dB(A)','Key Start','China','China','China','12 V - DC','-','-','-','-','-','-','-','-','-','-','-',0,'2026-12-22 10:38:09');
INSERT INTO "generators" VALUES(35,'Nippon_Sharyo_45kVA_Generator_Spec.xlsx',NULL,'28.11.2026','Date: 28.11.2026 | Unit: Nippon Sharyo 45kVA (NES 45 SH / Hino W04D-F) | 3 Phase','Nippon Sharyo','Japan','NES 45 SH','-','Hino','Japan','W04D-F','-','4 Cylinder','MFI','-','1500 r.p.m','Normally Aspirated','Water Cool','Nippon Sharyo','Japan','-','-','Brushless','3 Phase','45 KVA','36 KW','50 A','50 Hz','0.8 P.F','100 L','6.8 L/hr at 75% Load','2509 Hr','-','5''2" x 2''4" x 3''2"','1.2 ton','62 dB','Key Start','Japan','Japan','Japan','24 V - DC','30','20 + Lighting','15 + Lighting','12 + Lighting','10 + Lighting','23','15 + Lighting','11 + Lighting','9 + Lighting','7 + Lighting','လုပ်ငန်းသုံး ၊ စက်ရုံသုံး ၊ Hotel , Guest House , Restaurant , Salon , Aircon , Motor , Water Cooler , Air Cooler , ဒယ်နီ ၊ ပေါင်းအိုး',1,'2026-12-22 10:38:09');
INSERT INTO "generators" VALUES(36,'OnePlus_11kVA_KZM673_Generator_Spec.xlsx','673',NULL,'Unit: One Plus 11 KVA (ES 11000 DGS | 192 DC3241007A) | Single','One Plus','China','ES 11000 DGS','-','192','China','DC3241007A','-','1 Cylinder','MFI','14 hp','3000 r.p.m','Normally Aspirated','Air Cool','Brush - 2 Pole Alternator','-','-','-','Carbon','Single','11 KVA','8.5 KW','25 A','50 Hz','0.8 P.F','17 L','1.5 L/hr','-','-','3''8" x 1''9" x 2''7"','0.4 ton','77 dB(A)','Key Start','Key','China','China','12 V - DC','2','1','1','-','-','2','1','1','-','-','Aircon, Motor, Compressor, ဝရိန် ၊ ကျောက်စက် ၊ Dryer, ဒယ်နီ ၊ ပေါင်းအိုး ၊ အသေးစားလုပ်ငန်းသုံး ၊ အိမ်သုံး ၊ ဆိုင်သုံး',1,'2026-12-22 10:38:09');
INSERT INTO "generators" VALUES(37,'Peace_Brother_20kVA_ChangChai_Generator_Spec.xlsx',NULL,NULL,'Unit: Peace Brother 20 KVA (Chang Chai L32) | Single','Peace Brother','Local DG','-','-','Chang Chai','China','L32','3C1170688','1 Cylinder','MFI','32 hp','1500 r.p.m','Normally Aspirated','Water Cool','MinDong','China','-','-','Carbon','Single','20 KVA','20 KW','60 A','50 Hz','1 P.F','60 L','2 L/hr','-','-','-','-','-','Key Start','China','China','China','12 V - DC','-','-','-','-','-','-','-','-','-','-','-',0,'2026-12-22 10:38:10');
INSERT INTO "generators" VALUES(38,'Perkins_13kVA_KZM363_Generator_Spec.xlsx','363',NULL,'Unit: Perkins 13kVA (2014 / 403) | Single Phase','Perkins','UK','2014','-','Perkins','UK','403','-','3 Cylinder','MFI','17 hp','1500 r.p.m','Normally Aspirated','Water Cool','Stamford','UK','PI044F1','285039','Brushless','Single','13 KVA','10 KW','30 A','50 Hz','0.8 P.F','80 L','2 L/hr','-','-','5''3" x 2''4" x 4''4"','0.7 ton','75 dB(A)','Controller','UK - DSE','UK','DSE 4520','12 V - DC','4 + Lighting','3 + Lighting','2 + Lighting','1 + Lighting','1 + Lighting','4 + Lighting','3 + Lighting','2 + Lighting','1 + Lighting','1 + Lighting','-',1,'2026-12-22 10:38:10');
INSERT INTO "generators" VALUES(39,'Perkins_13kVA_KZM508_Generator_Spec.xlsx','508',NULL,'Unit: Perkins 13kVA (2014 / 403) | Single Phase','Perkins','UK','2014','872517272','Perkins','UK','403','-','3 Cylinder','MFI','17 hp','1500 r.p.m','Normally Aspirated','Water Cool','Stamford','UK','PI044F1','289938','Brushless','Single','13 KVA','10 KW','30 A','50 Hz','0.8 P.F','80 L','2 L/hr','-','-','5''3" x 2''4" x 4''4"','0.7 ton','75 dBA','Controller Start','DSE','UK','DSE 4520','12 V - DC','4 + Lighting','3','2','1','1','4','3','2','1','1','အိမ်သုံး ၊ ရုံးသုံး ၊ လုပ်ငန်းသုံး ၊ ဆိုင်သုံး ၊ အလှပြင်ဆိုင် ၊ စားသောက်ဆိုင် ၊ ဝရိန် ၊ ဆောက်လုပ်ရေး လုပ်ငန်း ၊ Aircon , Water - Air Cooler , ဝရိန် ၊ ဒယ်နီ ၊ ပေါင်းအိုး ၊ ဆိုလာအားသွင်း ၊ Motor , Compressor',1,'2026-12-22 10:38:10');
INSERT INTO "generators" VALUES(40,'Perkins_13kVA_OpenType_Generator_Spec.xlsx','ကာဗာမဲ့မီးစက်',NULL,'Unit: Perkins 13 (2014 | Perkins 403D) | Single','Perkins','UK','2014','-','Perkins','UK','403D','-','3 Cylinder','MFI','17 hp','1500 r.p.m','Normally Aspirated','Water Cool','Stamford','UK','PI044F','-','Brushless','Single','13 KVA','10 KW','50 A','50 Hz','0.8 P.F','50 L','2 L/hr','-','-','-','0.3 ton','-','Controller Start','DSE','UK','DSE 7320','12 V - DC','5','3','2','1','1','5','3','2','1','1','Aircon, Compressor, Motor, Refrigerator, Fan, Air Cooler, Water Cooler, Heater ၊ အိမ်သုံး ၊ ဆိုင်သုံး ၊ လုပ်ငန်းသုံး ၊ ရုံးသုံး ၊ Solar အားသွင်း',0,'2026-12-22 10:38:10');
INSERT INTO "generators" VALUES(41,'Perkins_20kVA_KZM215_Generator_Spec.xlsx','215',NULL,'Unit: Perkins 20 KVA (2015 | Perkins 404D-22) | 3 Phase','Perkins','UK','2015','-','Perkins','UK','404D-22','190450270','4 Cylinder','MFI','33 hp','1500 r.p.m','Normally Aspirated','Water Cool','Stamford','UK','PI 144D1','X15I371020','Brushless','3 Phase','20 KVA','16 KW','20 A','50 Hz','0.8 P.F','50 L','3 L/hr','-','-','7''5" x 3'' x 4''7"','0.8 ton','65 dB(A)','Controller Start','UK DSE','UK','DSE 7320','12 V - DC','10','8','6','4','2','8','6','4','2','2','Aircon, Compressor, Motor, ဒယ်နီ ၊ ပေါင်းအိုး ၊ ဝရိန် ၊ ကျောက်စက် ၊ Dryer, Water - Air Cooler ၊ လုပ်ငန်းသုံး ၊ အိမ်သုံး ၊ ဆိုင်သုံး ၊ တည်းခိုခန်း ၊ ဟိုတယ် ၊ စားသောက်ဆိုင် ၊ ဆောက်လုပ်ရေး',1,'2026-12-22 10:38:10');
INSERT INTO "generators" VALUES(42,'PowerLink_22.5kVA_KZM693_Generator_Spec.xlsx','693',NULL,'Unit: PowerLink 22.5kVA (4D2.7CG1) | Single / 3 Phase','PowerLink','China','-','-','PowerLink','China','4D2.7CG1','16083356','4 Cylinder','MFI','-','1500 r.p.m','Normally Aspirated','Water Cool','PowerLink','China','PL1E','R-291500','Brushless','Single / 3 Phase','22.5 KVA','18 KW','20 A','50 Hz','0.8 P.F','70 L','3.5 L/hr','-','-','5''8" x 2''4" x 3''8"','0.8 ton','75 dB(A)','Controller Start','China - DSE','China','DSE 4520','12 V - DC','12 + Lighting','8 + Lighting','6 + Lighting','4 + Lighting','3 + Lighting','9 + Lighting','6 + Lighting','4 + Lighting','3 + Lighting','2 + Lighting','အိမ်သုံး ၊ ရုံးသုံး ၊ လုပ်ငန်းသုံး ၊ အလှပြင်ဆိုင် ၊ ဆောက်လုပ်ရေးသုံး ၊ စားသောက်ဆိုင် ၊ Motor , Aircon , Compressor , Water - Air Cooler , ဝရိန် ၊ ဒယ်နီ ၊ ပေါင်းအိုး ၊ ရေခဲသေတ္တာ',1,'2026-12-22 10:38:10');
INSERT INTO "generators" VALUES(43,'PowerLink_Generator_Spec.xlsx',NULL,'22.11.2026','Date: 22.11.2026 | Unit: Power Link 60kVA (Cummins 4BTA3.9-G2) | 3 Phase','Power Link','China','GMS 60CS ; 2018','PIS1806/10','Cummins','China','4BTA 3.9-G2','78518289','4 Cylinder','MFI with Actuator','63 HP','1500 r.p.m','Turbo',NULL,'Stamford','UK','UCI 224 E1','G16L529531','Brushless','3 Phase','60 KVA','48 KW','87 A','50 Hz','0.8 P.F','360 L','10 L/h at 75 Load','3585 Hr','-','2.3 x 1.1 x 1.8 m','1554 kg (or) 1 တန်ခွဲကျော်','55 - 60 dB','Controller','DSE 4520','UK','DSE 4520','24 V - DC','35 + လိုက်တင် + ကွန်ပျူတာ + ရေတင်','24 + လိုက်တင် + ကွန်ပျူတာ + ရေတင်','18 + လိုက်တင် + ကွန်ပျူတာ + ရေတင်','12 + လိုက်တင် + ကွန်ပျူတာ + ရေတင်','9 + လိုက်တင် + ကွန်ပျူတာ + ရေတင်','24 + လိုက်တင်','16 + လိုက်တင်','13 + လိုက်တင်','10 + လိုက်တင်','8 + လိုက်တင်','Aircon, Motor, Fan, Compressor, ကုန်ထုတ်လုပ်ငန်း, Dryer, Water Cooler, Air Cooler, ရေပူ၊ ရေအေးစက် ၊ Audio, ဓာတ်လှေကား ၊ လုပ်ငန်းသုံး ၊ Hotel သုံး ၊ စက်ရုံသုံး ၊ ရုံးသုံး ၊ အိမ်သုံး ၊ ဆိုင်သုံး ၊ အလှပြင်ဆိုင်သုံး',1,'2026-12-22 10:38:10');
INSERT INTO "generators" VALUES(44,'RID_DG184H_Generator_Spec.xlsx','216','29.11.2026','Date: 29.11.2026 | Unit: RID 16kVA (DG 184H / Mitsubishi S4L) | Single / 3 Phase','RID','Germany','DG 184H','-','Mitsubishi','Japan','S4L','-','4 Cylinder','MFI','-','-','Normally Aspirated','Water Cool','Link','-','-','-','Brushless','Single / 3 Phase','16 KVA','12.8 KW','50 A','50 Hz','0.8 P.F','500 L','-','-','-','5''6" x 3''9" x 4''9"','0.8 ton','-','Controller Start','DSE','UK','DSE 7320 MKII','12 V - DC','6 + Lighting','4 + Lighting','2 + Lighting','1 + Lighting','1 + Lighting','5 + Lighting + Other','3 + Lighting + Other','3 + Lighting + Other','2 + Lighting + Other','2 + Lighting + Other','အိမ်သုံး ၊ ဆိုင်သုံး ၊ လုပ်ငန်းသုံး ၊ ရုံးသုံး ၊ စားသောက်ဆိုင်သုံး ၊ Salon ၊ Aircon , Motor , ရေခဲသေတ္တာ ၊ Lighting , ဝရိန် ၊ Water - Air Cooler ၊ ဒယ်နီ ၊ ပေါင်းအိုး',1,'2026-12-22 10:38:11');
INSERT INTO "generators" VALUES(45,'Shindaiwa_10kVA_KZM498_Generator_Spec.xlsx','498',NULL,'Unit: Shindaiwa 10kVA (DGW 280DM | Yanmar) | Single Phase','Shindaiwa','Japan','DGW 280DM','91637','Yanmar','Japan','-','-','3 Cylinder','MFI','-','3000 r.p.m','Normally Aspirated','Water Cool','Japan Brushless','Japan','-','-','Brushless','Single','10 KVA','10 KW','30 A','50 Hz','1 P.F','35 L','2 L/hr','-','-','4.6'' x 2.3'' x 2.8''','400 kg','62 dB(A)','Key Start','Japan','Japan','Japan','12 V - DC','-','-','-','-','-','-','-','-','-','-','-',1,'2026-12-22 10:38:11');
INSERT INTO "generators" VALUES(46,'Shindaiwa_3.5kW_KZM267_Generator_Spec.xlsx','267',NULL,'Unit: Shindaiwa 3.5 KVA (EGW 145 M | Yanmar GE 90 DEGS) | Single','Shindaiwa','Japan','EGW 145 M','91598','Yanmar','Japan','GE 90 DEGS','28337','1 Cylinder','MFI','8 hp','3000 r.p.m','Normally Aspirated','Air Cool','Japan','Japan','-','-','Carbon','Single','3.5 KVA','3.5 KW','10 A','50 Hz','1 P.F','10 L','1.3 L/hr','-','-','2''4" x 1''8" x 2''4"','-','65 dB(A)','Key Start','Japan','Japan','Japan','12 V - DC','1','1','1','-','-','1','1','1','-','-','Aircon, Motor, Lighting, ဝရိန် ၊ ကျောက်စက် ၊ အိမ်သုံး ၊ ရုံးသုံး ၊ အသေးစားလုပ်ငန်းသုံး',1,'2026-12-22 10:38:11');
INSERT INTO "generators" VALUES(47,'Yanmar_13kVA_Generator_Spec.xlsx',NULL,'29.11.2026','Date: 29.11.2026 | Unit: Yanmar 13kVA (3TNV) | Single Phase','Yanmar','Japan','2015','-','Yanmar','Japan','3TNV','-','3 Cylinder','MFI','17.7 hp','1500 r.p.m','Normally Aspirated','Water Cool','Stamford','UK','PI044G1','X16E 223023','Brushless','Single','13 KVA','10 KW','35 A','50 Hz','0.8 P.F','50 L','2 L/hr at 75% Load','-','-','6''4" x 3''5" x 4''','0.7 ton','70 dB(A)','Controller Start','DSE','UK','DSE 4520','12 V - DC','7','4 + Lighting','3 + Lighting','2 + Lighting','1 + Lighting','4 + Lighting','3','2 + Lighting','2 + Lighting','1 + Lighting','ရုံးသုံး ၊ အိမ်သုံး ၊ အသေးစား လုပ်ငန်းသုံး ၊ Salon ၊ စားသောက်ဆိုင် ၊ Aircon , Motor , Compressor , Water Cooler , Air Cooler , ဒယ်နီ ၊ ပေါင်းအိုး',1,'2026-12-22 10:38:11');
INSERT INTO "generators" VALUES(48,'Yanmar_13kVA_KZM236_Generator_Spec.xlsx','236',NULL,'Unit: Yanmar 13 KVA (2015 | Yanmar 3TNV-88) | Single','Yanmar','UK','2015','-','Yanmar','UK / Japan','3TNV-88','T6133','3 Cylinder','MFI','17 hp','1500 r.p.m','Normally Aspirated','Water Cool','Stamford','UK','PI044G1','X15I394008','Brushless','Single','13 KVA','10 KW','30 A','50 Hz','0.8 P.F','200 L','3 L/hr','-','-','5''4" x 2''4" x 4''4"','0.7 ton','68 dB(A)','Controller Start','DSE','UK','DSE 4520','12 V - DC','4','2','1','1','-','4','2','1','1','-','Aircon, Motor, Refrigerator, Dryer, Compressor, Welding, Water - Air Cooler, Solar Battery Charging ၊ စက်ရုံသုံး ၊ အိမ်သုံး ၊ ဆိုင်သုံး ၊ လုပ်ငန်းသုံး',1,'2026-12-22 10:38:11');
INSERT INTO "generators" VALUES(49,'Yanmar_13kVA_KZM269_Generator_Spec.xlsx','269',NULL,'Unit: Yanmar 13 KVA (Yanmar 3TNV-88) | Single','Yanmar','Japan','-','-','Yanmar','Japan','3TNV-88','0574','3 Cylinder','MFI','17 hp','1500 r.p.m','Normally Aspirated','Water Cool','Vigor','China','-','-','Brushless','Single','13 KVA','10 KW','30 A','50 Hz','0.8 P.F','60 L','2 L/hr','-','-','5''7" x 2''8" x 3''7"','0.7 ton','68 dB(A)','Controller Start','SmartGen','China','HGM 2661N','12 V - DC','4','2','1','1','-','4','2','1','1','-','Aircon, Motor, Refrigerator, Dryer, Compressor, Welding, Water - Air Cooler ၊ စက်ရုံသုံး ၊ အိမ်သုံး ၊ ဆိုင်သုံး ၊ လုပ်ငန်းသုံး',1,'2026-12-22 10:38:11');
INSERT INTO "generators" VALUES(50,'Yanmar_Generator_Spec.xlsx','223','29.11.2026','Date: 29.11.2026 | Unit: Yanmar 15kVA (3TNV88) | Single / 3 Phase','Yanmar','Japan','2015','-','Yanmar','Japan','3TNV 88','9704','3 Cylinder','MFI with Actuator','17.7 hp','1500 r.p.m','Normally Aspirated','Water Cool','Stamford','UK','PI044G1','G15A 53046','Brushless','Single / 3 Phase','15 KVA','12 KW','48A / 17A','50 Hz','0.8 P.F','50 L','3.5 L/hr at 70% Load','-','-','6''4" x 3''5" x 3''10"','0.7 ton','70 dB(A)','Controller Start','Smart Gen','China','HGM 1790N','12 V - DC','9','6','4','2 + Lighting','1 + Lighting','7','4','3','2 + Lighting','1 + Lighting','အိမ်သုံး ၊ ရုံးသုံး ၊ အသေးစား လုပ်ငန်းသုံး ၊ Salon ၊ Aircon , Water Cooler , Air Cooler , ဒယ်နီ ၊ ပေါင်းအိုး',1,'2026-12-22 10:38:11');
CREATE INDEX idx_generators_kzm_no ON generators(kzm_no);
CREATE INDEX idx_generators_brand ON generators(gen_brand);
CREATE INDEX idx_generators_kva ON generators(rated_kva);
CREATE INDEX idx_load_gen_id ON generator_load_capacities(generator_id);
CREATE VIEW v_generators_summary AS
SELECT
    id,
    kzm_no,
    gen_brand,
    gen_model,
    rated_kva,
    rated_kw,
    phase_type,
    eng_brand,
    eng_model,
    eng_serial_no,
    alt_brand,
    alt_model,
    ctrl_brand,
    ctrl_model,
    fuel_tank_capacity,
    fuel_consumption,
    weight,
    sound_level,
    has_photo,
    source_file
FROM generators
ORDER BY gen_brand, rated_kva, kzm_no;
DELETE FROM "sqlite_sequence";
INSERT INTO "sqlite_sequence" VALUES('generators',50);
INSERT INTO "sqlite_sequence" VALUES('generator_load_capacities',444);
COMMIT;

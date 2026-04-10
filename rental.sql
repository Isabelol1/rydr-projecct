CREATE TABLE `account` (
  `idAccount` int NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `Role` int DEFAULT NULL,
  `Auto's_idauto` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`idAccount`),
  UNIQUE KEY `email` (`email`)
);

INSERT INTO `account` (`idAccount`, `email`, `password`, `Role`, `Auto's_idauto`) VALUES
(9, 'kelvin@kelvin.nl', '$2y$12$w2fuXiPg1m2jC.C9BCCB5ebeEPNUcwxVp2StqdFJa9y62xwwmfKWK', NULL, 0),
(10, 'cassandra@cassandra.nl', '$2y$12$pVGqaOKe9t0QZZozeub4ueghtgx09JEKWb/ohSPhh6VCucC8Zpplm', NULL, 0);

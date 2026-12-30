-- Only for an EXISTING detsdb database. Back it up first. Run once.
-- These two queries must return no rows before you continue:
--   SELECT * FROM tblexpense WHERE ExpenseCost IS NULL OR ExpenseCost NOT REGEXP '^[0-9]{1,8}([.][0-9]{1,2})?$';
--   SELECT Email, COUNT(*) FROM tbluser GROUP BY Email HAVING COUNT(*) > 1;
ALTER TABLE tblexpense CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
ALTER TABLE tbluser CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
ALTER TABLE tblexpense MODIFY ExpenseCost DECIMAL(10,2) NOT NULL;
ALTER TABLE tbluser MODIFY MobileNumber VARCHAR(15);
ALTER TABLE `tbluser` ADD UNIQUE KEY `uniq_email` (`Email`);

CREATE TABLE `tblpasswordreset` (
  `UserId` int(10) NOT NULL PRIMARY KEY,
  `TokenHash` char(64) NOT NULL,
  `ExpiresAt` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

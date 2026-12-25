-- Project Community role migration.
-- Back up the database before running. This migration does not delete user or post data.
-- Run only if users.role does not already exist:
ALTER TABLE users
ADD COLUMN role ENUM('user','admin') NOT NULL DEFAULT 'user' AFTER password;

-- Existing accounts remain regular users until an administrator is provisioned
-- through: php tools/create_admin.php

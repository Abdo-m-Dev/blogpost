-- Project Community: add draft/published post visibility.
-- Existing posts become published because the new column defaults to 'published'.
-- Already applied locally on 2026-12-25; do not run again if posts.status exists.
ALTER TABLE posts
ADD COLUMN status ENUM('draft', 'published') NOT NULL DEFAULT 'published' AFTER image;

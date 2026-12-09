-- Runs once, the first time the database is created.

-- Registered users
CREATE TABLE users (
    id              SERIAL PRIMARY KEY,                 -- auto-increment id
    username        VARCHAR(32)  NOT NULL,
    email           VARCHAR(255) NOT NULL,
    password_hash   VARCHAR(255) NOT NULL,              -- never the plain password
    is_verified     BOOLEAN      NOT NULL DEFAULT FALSE,-- true after clicking the email link
    notify_comments BOOLEAN      NOT NULL DEFAULT TRUE, -- email me on new comments
    created_at      TIMESTAMP    NOT NULL DEFAULT NOW()
);

-- Username and email must be unique, ignoring case ("Bob" = "bob")
CREATE UNIQUE INDEX users_username_unique ON users (LOWER(username));
CREATE UNIQUE INDEX users_email_unique    ON users (LOWER(email));

-- One-time codes sent by email (account verification / password reset)
CREATE TABLE tokens (
    id          SERIAL PRIMARY KEY,
    user_id     INTEGER     NOT NULL REFERENCES users(id) ON DELETE CASCADE, -- deleted with the user
    type        VARCHAR(10) NOT NULL CHECK (type IN ('verify', 'reset')),
    token_hash  CHAR(64)    NOT NULL UNIQUE,            -- SHA-256 of the code (code itself is in the email)
    expires_at  TIMESTAMP   NOT NULL
);

-- Edited pictures
CREATE TABLE images (
    id          SERIAL PRIMARY KEY,
    user_id     INTEGER     NOT NULL REFERENCES users(id) ON DELETE CASCADE, -- author
    filename    VARCHAR(64) NOT NULL UNIQUE,            -- file name inside public/uploads
    created_at  TIMESTAMP   NOT NULL DEFAULT NOW()
);

-- Likes: one per user per image
CREATE TABLE likes (
    user_id     INTEGER NOT NULL REFERENCES users(id)  ON DELETE CASCADE,
    image_id    INTEGER NOT NULL REFERENCES images(id) ON DELETE CASCADE,
    PRIMARY KEY (user_id, image_id)                     -- same user can't like twice
);

-- Comments on images
CREATE TABLE comments (
    id          SERIAL PRIMARY KEY,
    image_id    INTEGER   NOT NULL REFERENCES images(id) ON DELETE CASCADE,
    user_id     INTEGER   NOT NULL REFERENCES users(id)  ON DELETE CASCADE,
    body        TEXT      NOT NULL CHECK (LENGTH(body) BETWEEN 1 AND 1000),
    created_at  TIMESTAMP NOT NULL DEFAULT NOW()
);

-- Migration: 004_sharing_referrals.sql
-- Adds share tokens for schedules and referral codes for users

-- Add share_token to schedules table for public sharing
ALTER TABLE schedules
ADD COLUMN share_token VARCHAR(32) NULL UNIQUE AFTER is_favorite,
ADD COLUMN is_public BOOLEAN DEFAULT FALSE AFTER share_token;

-- Add referral_code and referred_by to users table
ALTER TABLE users
ADD COLUMN referral_code VARCHAR(16) NULL UNIQUE AFTER premium_until,
ADD COLUMN referred_by INT UNSIGNED NULL AFTER referral_code,
ADD CONSTRAINT fk_referred_by FOREIGN KEY (referred_by) REFERENCES users(id) ON DELETE SET NULL;

-- Index for faster share token lookups
CREATE INDEX idx_schedule_share_token ON schedules(share_token);

-- Index for referral tracking
CREATE INDEX idx_user_referral_code ON users(referral_code);
CREATE INDEX idx_user_referred_by ON users(referred_by);


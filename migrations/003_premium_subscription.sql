-- Migration 003: Premium Subscription
-- Adds is_premium field to users for paywall functionality

-- Add is_premium column to users
ALTER TABLE users ADD COLUMN is_premium TINYINT(1) NOT NULL DEFAULT 0 AFTER role;

-- Add premium_until for future subscription expiry feature
ALTER TABLE users ADD COLUMN premium_until DATETIME NULL AFTER is_premium;

-- Admin users are automatically premium
UPDATE users SET is_premium = 1 WHERE role = 'admin';

# TODO List for Digital Library Access and Member Management System

## Database Setup
- [x] Create database.sql file with tables: users, books, categories, issues

## Common Files
- [x] Create includes/db.php for database connection
- [x] Create includes/functions.php for utility functions

## Admin Pages
- [x] Create admin/login.php
- [x] Create admin/dashboard.php
- [x] Create admin/manage_books.php
- [x] Create admin/view_requests.php
- [x] Create admin/reports.php
- [x] Create admin/manage_members.php
- [x] Create admin/logout.php

## Member Pages
- [x] Create member/register.php
- [x] Create member/login.php
- [x] Create member/dashboard.php
- [x] Create member/search_books.php
- [x] Create member/request_issue.php
- [x] Create member/track_books.php
- [x] Create member/logout.php

## New Features Implementation
- [x] Add fine_amount column to users table
- [x] Add fine column to issues table
- [x] Implement fine calculation on book returns (₹2 per day late)
- [x] Prevent new book requests if user has pending fines
- [x] Display pending fines on member dashboard
- [x] Add fine statistics to admin reports
- [x] Implement fine waiver functionality for admins
- [x] Update approval logic to set fixed 14-day due dates

## Fine Management System Updates
- [ ] Update database.sql to add fine_status column to users table
- [ ] Add fine management functions to includes/functions.php
- [ ] Update member/request_issue.php to check fine_status for unpaid fines
- [ ] Update member/track_books.php fine calculation to ₹10/day and set fine_status
- [ ] Update admin/dashboard.php to show pending fines section
- [ ] Update admin/reports.php to include payment confirmation functionality
- [ ] Update admin/waive_fine.php to handle payment confirmation instead of waiving

## Testing and Setup
- [ ] Set up MySQL database using database.sql
- [ ] Test application with XAMPP
- [ ] Ensure mobile responsiveness
- [ ] Test fine calculation and waiver functionality

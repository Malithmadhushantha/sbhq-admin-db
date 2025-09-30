# SBHQ Admin Database - Branch Management System

## Overview
A comprehensive branch management system for managing police department branches within the SBHQ administrative database.

## Features

### Branch Management
- **Create New Branches** - Add new police branches with complete information
- **View Branch List** - Display all branches with key information
- **Edit Branch Details** - Update existing branch information
- **Delete Branches** - Remove branches (only if no officers assigned)
- **View Branch Details** - Detailed view with assigned officers

### Branch Information Fields
- **අංශයේ නම සිංහලෙන්** (Branch Name in Sinhala) - Required
- **අංශයේ නම ඉංග්‍රීසියෙන්** (Branch Name in English) - Required, Unique
- **අංශය පිහිටි ස්ථානය සිංහලෙන්** (Branch Location in Sinhala) - Required
- **අංශය පිහිටි ස්ථානය ඉංග්‍රීසියෙන්** (Branch Location in English) - Required
- **අංශයේ කෙටි කේතය** (Branch Code) - Required, Unique
- **අංශයේ ඉමේල් ලිපිනය** (Branch Email) - Required, Unique
- **අංශයේ දුරකථන අංකය** (Branch Telephone) - Required

### Officer Assignment Integration
- **Officer Count Display** - Shows number of officers assigned to each branch
- **Officer List View** - Detailed view of all officers in a branch
- **Assignment Validation** - Prevents deletion of branches with assigned officers

## Navigation
- Access through sidebar: **අංශ** (Branches)
- Available at `/branches` route

## Database Structure
- **Table**: `branches_list`
- **Model**: `App\Models\BranchList`
- **Controller**: `App\Http\Controllers\BranchController`

### Database Schema
```sql
branches_list:
- id (Primary Key)
- branch_name (Unique)
- branch_name_sinhala
- branch_location_sinhala
- branch_location_english  
- branch_code (Unique)
- branch_email (Unique)
- branch_telephone
- created_at
- updated_at
```

## Routes
- `GET /branches` - Branch index page
- `GET /branches/create` - Create new branch form
- `POST /branches` - Store new branch
- `GET /branches/{branch}` - View branch details
- `GET /branches/{branch}/edit` - Edit branch form
- `PUT /branches/{branch}` - Update branch
- `DELETE /branches/{branch}` - Delete branch

## Validation Rules
- All fields are required except for updates where uniqueness is checked excluding current record
- Email format validation for branch_email
- Unique constraints on branch_name, branch_code, and branch_email
- Branch deletion prevented if officers are assigned

## Sample Data
The system includes sample branches:
- **පාලන අංශය** (Admin Branch) - SBAB/01
- **ප්‍රවාහන අංශය** (Transport Branch) - SBTB/03  
- **ප්‍රවර්ථන අංශය** (Logistics Branch) - SBLB/04
- **මාධ්‍ය අංශය** (Media Branch) - SBMB/02

## User Interface Features
- **Smart Form Assistance** - Auto-translation suggestions for Sinhala to English
- **Branch Code Generation** - Automatic branch code suggestions
- **Responsive Design** - Mobile-friendly interface
- **Officer Integration** - Direct links to officer management
- **Status Indicators** - Visual badges for branch codes and officer counts
- **Action Buttons** - Context-sensitive edit/delete controls

## Security Features
- **CSRF Protection** - All forms include CSRF tokens
- **Data Validation** - Server-side validation with user-friendly error messages
- **Relationship Protection** - Prevents data integrity issues
- **User Authentication** - Requires authenticated access

## Integration Points
- **Officer Model Relationship** - BranchList hasMany Officer
- **User Model Relationship** - BranchList hasMany User  
- **Navigation Integration** - Sidebar menu with active state tracking
- **Dashboard Integration** - Can be extended for branch statistics

This branch management system provides complete CRUD operations while maintaining data integrity and user experience standards.

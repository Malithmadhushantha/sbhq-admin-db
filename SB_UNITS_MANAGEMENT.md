# SBHQ Admin Database - SB Units Management System

## Overview
A comprehensive Special Branch Units management system for managing SB units across all provinces in Sri Lanka. This system maintains contact information and organizational structure for Special Branch units nationwide.

## Features

### SB Units Management
- **Create New SB Units** - Add new Special Branch units with complete information
- **View SB Units List** - Display all units organized by province and unit code
- **Edit Unit Details** - Update existing unit information
- **Delete Units** - Remove units from the system
- **View Unit Details** - Detailed view with contact information and administrative status

### Unit Information Fields
- **යුනිට් එක අයත් පළාත** (Province) - Required
- **යුනිට් කෝඩ් එක** (Unit Code) - Required, Unique (e.g., WP-U01, CP-U01)
- **යුනිට් එකේ නම සිංහලෙන්** (Unit Name in Sinhala) - Required
- **යුනිට් එකේ නම ඉංග්‍රීසියෙන්** (Unit Name in English) - Required
- **යුනිට් එකේ දුරකථන අංකය** (Unit Telephone) - Required
- **යුනිට් එකේ ඊමේල් ලිපිනය** (Unit Email) - Required, Unique
- **යුනිට් එකේ ස්ථානාධිපතිගේ නිලය හා නම** (Officer in Charge Rank & Name) - Required
- **යුනිට් එකේ ස්ථානාධිපතිගේ දුරකථන අංකය** (OIC Telephone) - Required
- **යුනිට් එක පළාත් ඕ අයිසි යටතේ ද** (Under Provincial OIC) - Required (ඔව්/නැත)

## Province Coverage
The system supports all 9 provinces of Sri Lanka:
- **Western Province** (බස්නාහිර පළාත) - WP
- **Central Province** (මධ්‍යම පළාත) - CP  
- **Southern Province** (දකුණු පළාත) - SP
- **Northern Province** (උතුරු පළාත) - NP
- **Eastern Province** (නැගෙනහිර පළාත) - EP
- **North Western Province** (වයඹ පළාත) - NW
- **North Central Province** (උතුරු මැද පළාත) - NC
- **Uva Province** (ඌව පළාත) - UV
- **Sabaragamuwa Province** (සබරගමුව පළාත) - SG

## Navigation
- Access through sidebar: **SB Units**
- Available at `/sb-units` route

## Database Structure
- **Table**: `sb_units`
- **Model**: `App\Models\SBUnit`
- **Controller**: `App\Http\Controllers\SBUnitController`

### Database Schema
```sql
sb_units:
- id (Primary Key)
- province (varchar)
- unit_code (varchar, unique)
- unit_name_sinhala (varchar)
- unit_name_english (varchar)
- unit_telephone (varchar)
- unit_email (varchar, unique)
- officer_in_charge_rank_name (varchar)
- officer_in_charge_telephone (varchar)
- under_provincial_oic (enum: 'ඔව්', 'නැත')
- created_at (timestamp)
- updated_at (timestamp)
```

## Routes
- `GET /sb-units` - SB Units index page
- `GET /sb-units/create` - Create new SB unit form
- `POST /sb-units` - Store new SB unit
- `GET /sb-units/{sbUnit}` - View SB unit details
- `GET /sb-units/{sbUnit}/edit` - Edit SB unit form
- `PUT /sb-units/{sbUnit}` - Update SB unit
- `DELETE /sb-units/{sbUnit}` - Delete SB unit

## Validation Rules
- All fields are required except for updates where uniqueness is checked excluding current record
- Email format validation for unit_email
- Unique constraints on unit_code and unit_email
- Province must be from predefined list
- Under Provincial OIC must be either 'ඔව්' or 'නැත'

## Sample Data
The system includes sample SB Units from across provinces:
- **WP-U01** - කොළඹ මධ්‍යම ඒකකය (Colombo Central Unit)
- **WP-U02** - ගම්පහ ප්‍රාදේශීය ඒකකය (Gampaha Regional Unit)  
- **CP-U01** - මහනුවර ප්‍රධාන ඒකකය (Kandy Main Unit)
- **SP-U01** - ගාල්ල දකුණු ඒකකය (Galle Southern Unit)
- **NP-U01** - යාපනය උතුරු ඒකකය (Jaffna Northern Unit)

## User Interface Features

### Smart Form Assistance
- **Auto Unit Code Generation** - Generates codes based on province (e.g., WP-U01)
- **Sinhala to English Translation** - Auto-suggests English names from Sinhala input
- **Email Auto-Generation** - Creates email addresses from unit names
- **Province Mapping** - Shows both English and Sinhala province names

### Contact Integration
- **Direct Calling Links** - Click-to-call for unit and OIC phone numbers
- **Email Links** - Direct mailto links for unit emails
- **Quick Contact Cards** - Easy access contact information in detail view

### Administrative Status Display
- **Provincial OIC Status** - Clear visual indication of reporting structure
- **Color-Coded Badges** - Green for "ඔව්" (Yes), Red for "නැත" (No)
- **Organizational Hierarchy** - Visual representation of command structure

## Security Features
- **CSRF Protection** - All forms include CSRF tokens
- **Data Validation** - Server-side validation with user-friendly error messages
- **Unique Constraints** - Prevents duplicate unit codes and emails
- **User Authentication** - Requires authenticated access

## Integration Points
- **Dashboard Integration** - Ready for SB units statistics and reporting
- **Navigation Integration** - Sidebar menu with active state tracking
- **Contact Management** - Centralized contact information for all SB units
- **Reporting Structure** - Clear hierarchy and command chain information

## Unit Code Convention
- **Format**: `{Province Code}-U{Sequential Number}`
- **Examples**: 
  - WP-U01 (Western Province Unit 01)
  - CP-U01 (Central Province Unit 01)
  - SP-U01 (Southern Province Unit 01)

This SB Units management system provides complete contact directory and organizational structure management for Special Branch units across Sri Lanka, enabling efficient communication and coordination within the SBHQ network.

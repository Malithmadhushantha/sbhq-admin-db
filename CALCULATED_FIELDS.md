# SBHQ Admin Database - Calculated Fields Documentation

## Overview
The system now includes 8 automatically calculated fields that are updated in real-time based on officer dates. These fields do not need to be stored in the database as they are computed dynamically.

## Calculated Fields

### 1. නිලධාරියාගේ වයස (Officer's Age)
- **Accessor**: `$officer->age`
- **Calculation**: From date_of_birth to current date
- **Format**: "26 වසර, 10 මාස, 14 දින"

### 2. විශ්‍රාම යාමට නියමිත දිනය (Retirement Date)
- **Accessor**: `$officer->retirement_date`
- **Calculation**: Date of birth + 60 years
- **Format**: "2058-11-16"

### 3. නිලධාරියාගේ සේවා කාලය (Service Period)
- **Accessor**: `$officer->service_period`
- **Calculation**: From service_joining_date to current date
- **Format**: "7 වසර, 1 මාස, 4 දින"

### 4. විශේෂ කාර්යාංශයෙහි සේවා කාලය (Special Bureau Service Period)
- **Accessor**: `$officer->special_bureau_service_period`
- **Calculation**: From special_bureau_attachment_date to current date
- **Format**: "5 වසර, 8 මාස, 15 දින"

### 5. විශේෂ කාර්යාංශ මූලස්ථානයෙහි සේවා කාලය (Special Bureau HQ Service Period)
- **Accessor**: `$officer->special_bureau_hq_service_period`
- **Calculation**: From special_bureau_hq_attachment_date to current date
- **Format**: "3 වසර, 3 මාස, 10 දින"

### 6. බ්රාන්ච් එකෙහි සේවා කාලය (Branch Service Period)
- **Accessor**: `$officer->branch_service_period`
- **Calculation**: From branch_attachment_date to current date
- **Format**: "3 වසර, 3 මාස, 10 දින"

### 7. දැනට සිටින නිලයෙහි සිටන සේවා කාලය (Current Rank Service Period)
- **Accessor**: `$officer->current_rank_service_period`
- **Calculation**: From current_rank_date to current date
- **Format**: "5 වසර, 9 මාස, 29 දින"

### 8. සේවය ස්ථිර වූ දින සිට වත්මන් දිනට කාලය (Service Confirmation Period)
- **Accessor**: `$officer->service_confirmation_period`
- **Calculation**: From service_confirmation_date to current date
- **Format**: "5 වසර, 1 මාස, 4 දින"
- **Note**: Only displays if academic_status is "සේවය ස්ථිරයි"

## Features

### Automatic Updates
- All calculations are performed in real-time when accessed
- No database updates needed - values are always current
- Calculations update daily as the current date changes

### Error Handling
- Returns null if required date field is missing
- Shows "අනාගත දිනයකි" for future dates
- Handles leap years and varying month lengths correctly

### Display Location
All calculated fields are displayed in the officer's CV view under a dedicated section:
**"ගණනය කරන ලද තොරතුරු (ස්වයංක්‍රීයව යාවත්කාලීන කරනු ලැබේ)"**

## Usage in Blade Templates
```blade
<!-- Display officer's age -->
@if($officer->age)
    <p>Age: {{ $officer->age }}</p>
@endif

<!-- Display retirement date -->
@if($officer->retirement_date)
    <p>Retirement: {{ $officer->retirement_date }}</p>
@endif
```

## Technical Implementation
- Uses Laravel Eloquent Accessor methods
- Utilizes Carbon date library for accurate calculations
- Automatically handles timezone and locale considerations
- Performance optimized - calculations only performed when accessed

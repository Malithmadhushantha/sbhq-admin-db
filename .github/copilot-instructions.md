# SBHQ Admin Database - AI Coding Agent Instructions

## Project Overview
This is a **Sri Lankan Police (SBHQ) Administrative Database Management System** built with Laravel 11. The application manages police officer records with hierarchical structures including ranks, branches, and administrative workflows.

## Domain Model
- **Users**: Police officers with `rank`, `regiment_number`, `name_with_initials`, `branch_id`
- **BranchList**: Police department branches (Admin Branch, Transport Branch, etc.) with Sinhala names
- **PoliceRank**: Unified police rank system with both Sinhala and English names (ජ්‍යෙ.නි.පො.ප./SDIG, etc.)
- **Relationships**: User belongs to Branch, User has Rank (string-based foreign key), Officer belongs to PoliceRank

## Key Architecture Patterns

### Database Schema Design
- Uses **string-based foreign key** for user ranks: `User.rank` → `PoliceRank.english_rank`
- Uses **integer foreign key** for officer ranks: `Officer.police_rank_id` → `PoliceRank.id`
- Standard integer foreign keys for branches: `User.branch_id` → `BranchList.id`
- SQLite database with migrations in `database/migrations/`
- Custom User model extends Authenticatable with police-specific fields

### Frontend Stack
- **Hybrid CSS**: TailwindCSS + Bootstrap 5 (unusual combination - both frameworks coexist)
- **AlpineJS** for JavaScript reactivity
- **Vite** build system with Laravel plugin
- **Blade templates** with component-based architecture (`<x-app-layout>`)

## Critical Development Workflows

### Database Operations
```bash
# Fresh migration with seeding
php artisan migrate:fresh --seed

# Use SamplePoliceOfficerSeeder for test data
php artisan db:seed --class=SamplePoliceOfficerSeeder
```

### Build & Development
```bash
# Frontend development
npm run dev          # Vite development server
npm run build       # Production build

# Full development stack (from composer.json)
composer run dev    # Runs: server + queue + logs + vite concurrently
```

### Testing
```bash
composer run test   # Runs PHPUnit tests
php artisan test    # Alternative test command
```

## Project-Specific Conventions

### Model Relationships
- Use `branch()` and `rankInfo()` methods on User model for relationships
- Rank relationship uses string matching: `belongsTo(PoliceRank::class, 'rank', 'english_rank')`

### Naming Patterns
- Police-specific field naming: `name_with_initials`, `regiment_number`
- Table names: `branches_list`, `police_ranks` (consolidated rank system)
- Route naming follows Laravel conventions with `name()` method

### Authentication Context
- Users are police officers, not generic users
- Display format: `{{ Auth::user()->rank }} {{ Auth::user()->name_with_initials }}`
- Profile pictures stored as file paths in `profile_picture` field

## Integration Points
- **Laravel Breeze** for authentication scaffolding
- **Vite asset compilation** with HMR for development
- **Composer scripts** for unified development workflow
- **SQLite** as default database (configured in `config/database.php`)

## File Structure Priorities
- Models in `app/Models/` define core police domain entities
- Seeders in `database/seeders/` provide realistic test data with Sri Lankan names
- Views use Bootstrap components within Laravel Blade syntax
- Frontend assets compiled through Vite pipeline (`resources/js/app.js`)

When modifying this codebase:
1. Maintain the dual CSS framework approach (Tailwind + Bootstrap)
2. Use proper police hierarchy context in UI displays
3. Follow the string-based rank foreign key pattern
4. Keep Sri Lankan police context in sample data and naming

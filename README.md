# Ortholog Finder Tool

A web-based tool for querying and analyzing orthologous proteins across five model organisms, integrating data from multiple ortholog databases and pathway resources.

## Organisms

- *Arabidopsis thaliana* (AT)
- *Drosophila melanogaster* (DM)
- *Saccharomyces cerevisiae* (SC)
- *Schizosaccharomyces pombe* (SP)
- *Homo sapiens* (HS)

## Data Sources

- **Ortholog databases:** InParanoid, OrthoMCL, HomoloGene, eggNOG, OMA
- **Pathway databases:** KEGG, Reactome
- **Protein identifiers:** UniProt

## Requirements

- PHP 8.2+
- MySQL 5.7+
- Composer (for development/testing)

## Setup

```bash
# Install dev dependencies
php composer.phar install

# Start MySQL (if using Anaconda)
mysqld --datadir=/tmp/mysql_data --socket=/tmp/mysql.sock &

# Start PHP development server
php -S localhost:8080
```

Login credentials are configured in `_includes/mysql.php`.

## Testing

```bash
# Run all tests
php vendor/bin/phpunit

# Run with verbose output
php vendor/bin/phpunit --testdox
```

32 tests covering:
- **FajlBeolvasTest** — CSV/TSV file parsing (faj, path, db, reg types)
- **IncludeValuesTest** — Configuration values and static data integrity
- **PageRoutingTest** — URL routing logic and include file mapping

## Project Structure

```
_includes/          PHP includes (core logic, DB connection, logging)
_dataset/           Ortholog and pathway data files (CSV/TSV)
_media/             Frontend assets (JS, CSS, images, fonts)
_download/          Downloadable data files
_query/             Generated JSON query results
tests/              PHPUnit tests and fixtures
```

## History

Originally developed in 2014 at King's College London & Fondazione Edmund Mach. Updated for PHP 8.2 compatibility in 2025.

## Author

Zoltan Dul

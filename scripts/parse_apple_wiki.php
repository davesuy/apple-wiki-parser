<?php
/**
 * Apple Wiki Parser
 *
 * Parses the saved HTML from TheAppleWiki Models page and extracts device data
 * for insertion into the devices__ios table.
 *
 * Usage: php scripts/parse_apple_wiki.php
 */

require_once __DIR__ . '/../vendor/autoload.php';

class AppleWikiParser
{
    private string $htmlFile;
    private array $devices = [];

    public function __construct(string $htmlFile)
    {
        $this->htmlFile = $htmlFile;
    }

    /**
     * Parse the HTML file and extract device data
     */
    public function parse(): array
    {
        if (!file_exists($this->htmlFile)) {
            throw new Exception("HTML file not found: {$this->htmlFile}");
        }

        $html = file_get_contents($this->htmlFile);

        // Use DOMDocument to parse HTML
        $dom = new DOMDocument();
        libxml_use_internal_errors(true); // Suppress HTML5 warnings
        $dom->loadHTML($html);
        libxml_clear_errors();

        $xpath = new DOMXPath($dom);

        // Find all tables with class 'wikitable'
        $tables = $xpath->query("//table[contains(@class, 'wikitable')]");

        foreach ($tables as $table) {
            $this->parseTable($table, $xpath);
        }

        return $this->devices;
    }

    /**
     * Parse a single table and extract device information
     */
    private function parseTable(DOMElement $table, DOMXPath $xpath): void
    {
        // Get the heading before this table to determine generation
        $previousHeading = $this->getPreviousHeading($table, $xpath);

        $rows = $xpath->query(".//tr", $table);
        $headers = [];

        foreach ($rows as $index => $row) {
            $cells = $xpath->query(".//td | .//th", $row);

            // First row is usually headers
            if ($index === 0) {
                foreach ($cells as $cell) {
                    $headers[] = trim($cell->textContent);
                }
                continue;
            }

            // Skip if not enough cells
            if ($cells->length === 0) {
                continue;
            }

            $rowData = [];
            foreach ($cells as $cellIndex => $cell) {
                $headerName = $headers[$cellIndex] ?? "column_$cellIndex";
                $rowData[$headerName] = trim($cell->textContent);
            }

            // Parse the row data into our schema
            $device = $this->parseRowData($rowData, $previousHeading);

            if ($device) {
                $this->devices[] = $device;
            }
        }
    }

    /**
     * Get the heading (h2, h3, etc.) that precedes this table
     */
    private function getPreviousHeading(DOMElement $table, DOMXPath $xpath): string
    {
        $previousNode = $table->previousSibling;

        while ($previousNode) {
            if ($previousNode->nodeType === XML_ELEMENT_NODE) {
                $nodeName = strtolower($previousNode->nodeName);
                if (in_array($nodeName, ['h1', 'h2', 'h3', 'h4', 'h5', 'h6'])) {
                    return trim($previousNode->textContent);
                }
            }
            $previousNode = $previousNode->previousSibling;
        }

        return 'Unknown';
    }

    /**
     * Parse row data and map to our database schema
     */
    private function parseRowData(array $rowData, string $generation): ?array
    {
        // Skip empty rows
        if (empty(array_filter($rowData))) {
            return null;
        }

        // Map the various column names to our schema fields
        $device = [
            'generation' => $this->cleanString($generation),
            'a_number' => $this->extractValue($rowData, ['A Number', 'A-Number', 'A#']),
            'bootrom' => $this->extractValue($rowData, ['BootROM', 'Boot ROM', 'Bootrom']),
            'fcc_id' => $this->extractValue($rowData, ['FCC ID', 'FCC-ID', 'FCC']),
            'internal_name' => $this->extractValue($rowData, ['Internal Name', 'Internal name', 'Codename']),
            'identifier' => $this->extractValue($rowData, ['Identifier', 'Board ID', 'Model Identifier']),
            'finish' => $this->extractValue($rowData, ['Finish', 'Color', 'Colour']),
            'capacity' => $this->extractCapacity($rowData),
            'model' => $this->extractValue($rowData, ['Model', 'Model Number', 'Model #']),
        ];

        // Skip if we don't have at least a model or identifier
        if (empty($device['model']) && empty($device['identifier'])) {
            return null;
        }

        return $device;
    }

    /**
     * Extract value from row data by trying multiple possible column names
     */
    private function extractValue(array $rowData, array $possibleKeys): string
    {
        foreach ($possibleKeys as $key) {
            if (isset($rowData[$key]) && !empty($rowData[$key])) {
                return $this->cleanString($rowData[$key]);
            }
        }
        return '';
    }

    /**
     * Extract and normalize capacity value
     */
    private function extractCapacity(array $rowData): string
    {
        $capacity = $this->extractValue($rowData, ['Capacity', 'Storage', 'Size']);

        // Normalize capacity format (e.g., "16 GB" -> "16GB")
        $capacity = preg_replace('/\s*([GT])B\s*/i', '$1B', $capacity);

        return $capacity;
    }

    /**
     * Clean and normalize string values
     */
    private function cleanString(string $value): string
    {
        // Remove extra whitespace
        $value = preg_replace('/\s+/', ' ', $value);
        $value = trim($value);

        // Remove [edit] links and other wiki artifacts
        $value = preg_replace('/\[edit\]/i', '', $value);

        return $value;
    }

    /**
     * Generate MySQL INSERT statements
     */
    public function generateInsertStatements(): string
    {
        $sql = "-- Apple Devices iOS Import\n";
        $sql .= "-- Generated: " . date('Y-m-d H:i:s') . "\n\n";

        foreach ($this->devices as $device) {
            $values = [
                $this->escapeSql($device['generation']),
                $this->escapeSql($device['a_number']),
                $this->escapeSql($device['bootrom']),
                $this->escapeSql($device['fcc_id']),
                $this->escapeSql($device['internal_name']),
                $this->escapeSql($device['identifier']),
                $this->escapeSql($device['finish']),
                $this->escapeSql($device['capacity']),
                $this->escapeSql($device['model']),
            ];

            $sql .= "INSERT INTO `devices__ios` (`generation`, `a_number`, `bootrom`, `fcc_id`, `internal_name`, `identifier`, `finish`, `capacity`, `model`) VALUES \n";
            $sql .= "  (" . implode(', ', $values) . ");\n";
        }

        return $sql;
    }

    /**
     * Escape string for SQL
     */
    private function escapeSql(string $value): string
    {
        $value = addslashes($value);
        return "'" . $value . "'";
    }

    /**
     * Get parsed devices as JSON
     */
    public function toJson(): string
    {
        return json_encode($this->devices, JSON_PRETTY_PRINT);
    }

    /**
     * Get parsed devices array
     */
    public function getDevices(): array
    {
        return $this->devices;
    }
}

// Main execution
if (php_sapi_name() === 'cli') {
    try {
        $htmlFile = __DIR__ . '/../storage/app/apple_wiki_models.html';

        echo "Apple Wiki Parser\n";
        echo "================\n\n";

        if (!file_exists($htmlFile)) {
            echo "Error: HTML file not found at: $htmlFile\n";
            echo "Please save the Apple Wiki Models page to this location.\n";
            exit(1);
        }

        $parser = new AppleWikiParser($htmlFile);
        $devices = $parser->parse();

        echo "Parsed " . count($devices) . " devices\n\n";

        // Save JSON output
        $jsonFile = __DIR__ . '/../storage/app/parsed_devices.json';
        file_put_contents($jsonFile, $parser->toJson());
        echo "JSON saved to: $jsonFile\n";

        // Save SQL output
        $sqlFile = __DIR__ . '/../storage/app/devices_insert.sql';
        file_put_contents($sqlFile, $parser->generateInsertStatements());
        echo "SQL INSERT statements saved to: $sqlFile\n";

        echo "\nDone!\n";

    } catch (Exception $e) {
        echo "Error: " . $e->getMessage() . "\n";
        exit(1);
    }
}


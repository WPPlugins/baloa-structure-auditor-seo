<?php
declare(strict_types=1);

/**
 * BaloaStructureAuditorSEO\Core\DTO\AnalysisContext
 * 
 * Context object passed to analyzers. Contains HTML, URL, and additional environment data.
 */

namespace BaloaStructureAuditorSEO\Core\DTO;

if ( ! defined( 'ABSPATH' ) ) exit;

class AnalysisContext {

    public string $html;
    public string $url;
    public array $extra;

    /**
     * @param string $html  HTML content to analyze.
     * @param string $url   URL of the content being analyzed.
     * @param array  $extra Extra contextual parameters.
     */
    public function __construct(
        string $html,
        string $url = '',
        array $extra = []
    ) {
        $this->html  = $html;
        $this->url   = $url;
        $this->extra = $extra;
    }
}

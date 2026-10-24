<?php
declare(strict_types=1);

namespace Brammo\BootstrapUI\View\Helper;

use Cake\View\Helper;
use Cake\View\StringTemplateTrait;

/**
 * Table Helper
 *
 * @phpstan-extends \Cake\View\Helper<\Cake\View\View>
 */
class TableHelper extends Helper
{
    use StringTemplateTrait;

    /**
     * Default config for the helper.
     *
     * @var array<string, mixed>
     */
    protected array $_defaultConfig = [
        'templates' => [
            'wrapper' => '<div{{attrs}}>{{content}}</div>',
            'table' => '<table{{attrs}}>{{content}}</table>',
            'header' => '<thead{{attrs}}>{{content}}</thead>',
            'body' => '<tbody{{attrs}}>{{content}}</tbody>',
            'row' => '<tr{{attrs}}>{{content}}</tr>',
            'headerCell' => '<th{{attrs}}>{{content}}</th>',
            'bodyCell' => '<td{{attrs}}>{{content}}</td>',
        ],
    ];

    /**
     * Default attributes for the templates
     *
     * @var array<string, array<string, string>>
     */
    protected array $_defaultAttributes = [
        'wrapper' => [
            'class' => 'table-responsive',
        ],
        'table' => [
            'class' => 'table',
        ],
    ];

    /**
     * The table header.
     *
     * @var array<int, mixed>
     */
    protected array $header = [];

    /**
     * The table header options
     *
     * @var array<string, mixed>
     */
    protected array $headerOptions = [];

    /**
     * The table body
     *
     * @var array<int, array{data: array<int, mixed>, options: array<string, mixed>}>
     */
    protected array $body = [];

    /**
     * The table body options
     *
     * @var array<string, mixed>
     */
    protected array $bodyOptions = [];

    /**
     * Sets up the table header
     *
     * Each cell is either content, `[content, attrs]`, or `[content => attrs]`.
     *
     * @param array<int, mixed> $data Header cells
     * @param array<string, mixed> $options HTML attributes for the thead element
     * @return $this
     */
    public function header(array $data, array $options = [])
    {
        $this->header = $data;
        $this->headerOptions = $options;

        return $this;
    }

    /**
     * Adds a table row
     *
     * Each cell is either content, `[content, attrs]`, or `[content => attrs]`.
     *
     * @param array<int, mixed> $data Row cells
     * @param array<string, mixed> $options HTML attributes for the row element
     * @return $this
     */
    public function row(array $data, array $options = [])
    {
        $this->body[] = ['data' => $data, 'options' => $options];

        return $this;
    }

    /**
     * Sets the body options
     *
     * @param array<string, mixed> $options HTML attributes for the body element
     * @return $this
     */
    public function body(array $options)
    {
        $this->bodyOptions = $options;

        return $this;
    }

    /**
     * Renders the table
     *
     * Options:
     * - `wrapper`: HTML attributes for the wrapper div
     * - `table`: HTML attributes for the table element
     * - `body`: HTML attributes for the tbody element
     *
     * Wrapper and table attributes are merged with the defaults; a `class` replaces the default class.
     *
     * @param array<string, mixed> $options Options
     * @return string
     */
    public function render(array $options = []): string
    {
        /** @var array<string, mixed> $wrapperAttrs */
        $wrapperAttrs = is_array($options['wrapper'] ?? null) ? $options['wrapper'] : [];
        /** @var array<string, mixed> $tableAttrs */
        $tableAttrs = is_array($options['table'] ?? null) ? $options['table'] : [];

        if (is_array($options['body'] ?? null)) {
            $this->bodyOptions = $options['body'] + $this->bodyOptions;
        }

        $templater = $this->templater();

        return $templater->format('wrapper', [
            'attrs' => $templater->formatAttributes($this->mergeAttributes('wrapper', $wrapperAttrs)),
            'content' => $templater->format('table', [
                'attrs' => $templater->formatAttributes($this->mergeAttributes('table', $tableAttrs)),
                'content' => $this->renderHeader() . $this->renderBody(),
            ]),
        ]);
    }

    /**
     * Renders table header
     *
     * @return string
     */
    private function renderHeader(): string
    {
        $header = $this->header;
        $headerOptions = $this->headerOptions;
        $this->header = [];
        $this->headerOptions = [];

        if (empty($header)) {
            return '';
        }

        $templater = $this->templater();

        $cells = [];
        foreach ($header as $cell) {
            [$content, $attrs] = $this->parseCell($cell);
            $cells[] = $templater->format('headerCell', [
                'attrs' => $templater->formatAttributes($attrs),
                'content' => $content,
            ]);
        }

        return $templater->format('header', [
            'attrs' => $templater->formatAttributes($headerOptions),
            'content' => $templater->format('row', ['content' => implode(' ', $cells)]),
        ]);
    }

    /**
     * Renders table body
     *
     * @return string
     */
    private function renderBody(): string
    {
        $body = $this->body;
        $bodyOptions = $this->bodyOptions;
        $this->body = [];
        $this->bodyOptions = [];

        if (empty($body)) {
            return '';
        }

        $templater = $this->templater();

        $rows = [];
        foreach ($body as $row) {
            $cells = [];
            foreach ($row['data'] as $cell) {
                [$content, $attrs] = $this->parseCell($cell);
                $cells[] = $templater->format('bodyCell', [
                    'attrs' => $templater->formatAttributes($attrs),
                    'content' => $content,
                ]);
            }

            $rows[] = $templater->format('row', [
                'attrs' => $templater->formatAttributes($row['options']),
                'content' => implode(' ', $cells),
            ]);
        }

        return $templater->format('body', [
            'attrs' => $templater->formatAttributes($bodyOptions),
            'content' => implode(' ', $rows),
        ]);
    }

    /**
     * Split a cell into content and attributes
     *
     * Accepts `content`, `[content]`, `[content, attrs]`, or `[content => attrs]`.
     *
     * @param mixed $cell Cell definition
     * @return array{0: mixed, 1: array<string, mixed>}
     */
    private function parseCell(mixed $cell): array
    {
        if (!is_array($cell)) {
            return [$cell, []];
        }

        if (array_key_exists(0, $cell)) {
            $attrs = $cell[1] ?? [];

            return [$cell[0], is_array($attrs) ? $attrs : []];
        }

        $attrs = current($cell);

        return [key($cell), is_array($attrs) ? $attrs : []];
    }

    /**
     * Merge default attributes with provided attributes
     *
     * @param string $template The template name
     * @param array<string, mixed> $attrs The attributes to merge
     * @return array<string, mixed>
     */
    protected function mergeAttributes(string $template, array $attrs): array
    {
        $defaults = $this->_defaultAttributes[$template] ?? [];

        return $attrs + $defaults;
    }
}

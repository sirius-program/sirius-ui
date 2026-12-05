<?php

declare(strict_types=1);

namespace Sirius\Ui\Table;

final readonly class RowNumberColumn extends Column
{
    public function __construct(?string $label = null, ?string $width = null, string $class = '', string $style = '')
    {
        parent::__construct('__row_number', $label ?? __('sirius::sirius-ui.table.row_number'), width: $width, class: $class, style: $style);
    }
}

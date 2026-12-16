<?php

declare(strict_types=1);

namespace App\DesignSystem\Boxes;

use App\DesignSystem\Boxes\Concerns\IsDesignSystemBox;
use App\DesignSystem\Boxes\Contracts\Box;
use App\DesignSystem\Examples\Example;
use Juaniquillo\BackendDesignSystem\Components\Alert;
use Juaniquillo\BackendDesignSystem\Components\Stack;
use Juaniquillo\BackendDesignSystem\Designs\Design;

final class Alerts implements Box
{
    use IsDesignSystemBox;

    public const NAME = 'Alerts';

    public function components(Design $design): array
    {
        return [
            Alert::make($design)->variant(Alert::INFO)->title('Heads up')->body('Your trial ends in three days.'),
            Alert::make($design)->variant(Alert::SUCCESS)->title('Saved')->body('Your changes are live.'),
            Alert::make($design)->variant(Alert::WARNING)->title('Careful')->body('This action cannot be undone.'),
            Alert::make($design)->variant(Alert::DANGER)->title('Failed')->body('The export did not finish.'),
        ];
    }

    /**
     * @return array<int, Example>
     */
    public function examples(): array
    {
        return [
            new Example(
                'Form feedback',
                'Success confirms the action; danger explains what to fix.',
                fn (Design $design): Stack => Stack::make($design)->children([
                    Alert::make($design)->variant(Alert::SUCCESS)->title('Saved')->body('The invoice was sent.'),
                    Alert::make($design)->variant(Alert::DANGER)->title('Payment failed')->body('The card was declined. Update it and retry.'),
                ]),
            ),
        ];
    }
}

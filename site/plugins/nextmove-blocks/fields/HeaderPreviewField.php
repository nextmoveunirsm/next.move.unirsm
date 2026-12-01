<?php

namespace NextMove\Fields;

use Kirby\Form\Field\DisplayField;

class HeaderPreviewField extends DisplayField
{
    public function props(): array
    {
        $site = $this->model()->kirby()->site();
        $logo = $site->logo()->toFile();
        $menuItems = [];

        foreach ($site->menu()->toStructure() as $item) {
            $linkedPage = $item->page()->toPage();
            if ($linkedPage) {
                $menuItems[] = $item->label()->isNotEmpty()
                    ? $item->label()->value()
                    : $linkedPage->title()->value();
            }
        }

        return [
            ...parent::props(),
            'siteTitle' => $site->title()->value(),
            'logoUrl'   => $logo ? $logo->url() : null,
            'menuItems' => $menuItems,
        ];
    }
}

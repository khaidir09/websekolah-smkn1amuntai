<?php

namespace App\Filament\Forms;

use Filament\Forms\Components\RichEditor;

/** RichEditor standar. HTML-nya dibersihkan lagi oleh cast PurifiedHtml di model. */
final class Editors
{
    public static function rich(string $name): RichEditor
    {
        return RichEditor::make($name)
            ->fileAttachmentsDisk('public')
            ->fileAttachmentsDirectory('assets/editor')
            ->fileAttachmentsVisibility('public')
            ->fileAttachmentsAcceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
            ->fileAttachmentsMaxSize(2048)
            ->columnSpanFull();
    }
}

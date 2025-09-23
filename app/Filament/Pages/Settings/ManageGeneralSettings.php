<?php

namespace App\Filament\Pages\Settings;

use BackedEnum;
use Filament\Schemas\Schema;
use App\Models\Master\Currency;
use App\Settings\ThemeSettings;
use Filament\Pages\SettingsPage;
use App\Settings\GeneralSettings;
use Filament\Support\Icons\Heroicon;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Tabs;
use Illuminate\Support\Facades\Storage;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Forms\Concerns\InteractsWithForms;
use App\Filament\Support\Traits\Settings\HasSettingsNavigation;

class ManageGeneralSettings extends SettingsPage
{
    use HasSettingsNavigation;
    // use InteractsWithForms;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string $settings = GeneralSettings::class;

    public static function getNavigationLabel(): string
    {
        return 'Settings';
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make()->schema([
                    Tab::make('General')->schema([
                        TextInput::make('site_name')
                            ->required(),

                        FileUpload::make('site_logo')
                            ->label('Site Logo')
                            ->image()
                            ->directory('images/logo')
                            ->disk('public')
                            ->visibility('public')
                            ->deleteUploadedFileUsing(function ($file, GeneralSettings $generalSettings) {
                                Storage::disk('public')->delete($file);
                                $generalSettings->site_logo = null;
                                $generalSettings->save();
                            })
                            ->nullable(),

                        // Select::make('currency_id')
                        //     ->label('System currency')
                        //     ->options(Currency::pluck('name', 'id')),

                        // Select::make('default_currency_id')
                        //     ->label('Default currency')
                        //     ->options(Currency::pluck('name', 'id'))
                    ]),
                    Tab::make('Application')->schema([
                        Select::make('navigation_type')
                            ->required()
                            ->options([
                                'sidebar' => 'Sidebar',
                                'topbar' => 'Topbar'
                            ]),
                        Select::make('content_width')
                            ->required()
                            ->options([
                                '7xl' => 'Large',
                                'full' => 'Full',
                            ]),
                        Toggle::make('spa_mode')
                            ->required()
                            ->reactive(),
                        Toggle::make('spa_mode_prefetching')
                            ->required()
                            ->visible(fn($get) => $get('spa_mode') === true),
                    ]),
                ])->columnSpanFull()
                    ->columns(2)
                    ->persistTabInQueryString()
                    ->persistTab()
                    ->id('general-settings-tabs'),
            ]);
    }

    protected function afterSave(): void
    {
        // This runs after the settings are saved
        $this->redirect(request()->header('Referer') ?? url()->current());
    }
}

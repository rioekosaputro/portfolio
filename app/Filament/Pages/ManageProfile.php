<?php

namespace App\Filament\Pages;

use App\Models\Profile;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

/**
 * @property-read Schema $form
 */
class ManageProfile extends Page
{
    protected string $view = 'filament.pages.manage-profile';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserCircle;

    protected static ?string $navigationLabel = 'Profil & Konten Utama';

    protected static ?string $title = 'Profil & Konten Utama';

    protected static ?int $navigationSort = 1;

    /** @var array<string, mixed> | null */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill($this->getRecord()->attributesToArray());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Form::make([
                    Tabs::make('Konten')->tabs([
                        Tab::make('Hero & Foto')->schema([
                            FileUpload::make('photo')
                                ->label('Foto profil')
                                ->image()
                                ->imageEditor()
                                ->disk(config('filesystems.content_disk'))
                                ->directory('profile')
                                ->visibility('public')
                                ->maxSize(4096)
                                ->helperText('Rasio ideal 3:4. Maksimal 4 MB.'),
                            TextInput::make('first_name')->label('Nama depan (baris pertama)')->required()->maxLength(60),
                            TextInput::make('last_name')->label('Nama belakang (baris merah)')->maxLength(60),
                            TextInput::make('hero_tag')->label('Teks kecil di atas nama')->maxLength(255),
                            Textarea::make('hero_role')->label('Peran / headline')->rows(2),
                            Textarea::make('hero_sub')->label('Deskripsi singkat')->rows(3),
                            TextInput::make('status_text')->label('Status di bar atas')->maxLength(255),
                            TextInput::make('location')->label('Lokasi di bar atas')->maxLength(255),
                        ]),
                        Tab::make('Tentang Saya')->schema([
                            Textarea::make('about_title')->label('Judul (Enter untuk baris baru)')->rows(2),
                            RichEditor::make('about_body')
                                ->label('Deskripsi tentang saya')
                                ->toolbarButtons(['bold', 'italic', 'link', 'bulletList', 'orderedList', 'undo', 'redo']),
                            Repeater::make('stats')
                                ->label('Angka statistik')
                                ->schema([
                                    TextInput::make('number')->label('Angka')->required(),
                                    TextInput::make('label')->label('Keterangan')->required(),
                                ])
                                ->columns(2)
                                ->addActionLabel('Tambah statistik'),
                            TagsInput::make('soft_skills')
                                ->label('Soft skill (tampil di bagian Keahlian)')
                                ->placeholder('Ketik lalu Enter')
                                ->reorderable(),
                        ]),
                        Tab::make('Judul Bagian')->schema([
                            TextInput::make('experience_title')->label('Judul Pengalaman')->maxLength(255),
                            TextInput::make('projects_title')->label('Judul Proyek')->maxLength(255),
                            TextInput::make('skills_title')->label('Judul Keahlian')->maxLength(255),
                            TextInput::make('education_title')->label('Judul Pendidikan')->maxLength(255),
                        ]),
                        Tab::make('Kontak')->schema([
                            TextInput::make('contact_title')->label('Judul')->maxLength(255),
                            Textarea::make('contact_text')->label('Teks ajakan')->rows(2),
                            TextInput::make('email')->label('Email')->email()->maxLength(255),
                            TextInput::make('linkedin_url')->label('Link LinkedIn')->url()->maxLength(255),
                            TextInput::make('github_url')->label('Link GitHub (opsional)')->url()->maxLength(255),
                            TextInput::make('footer_text')->label('Teks footer')->maxLength(255),
                        ]),
                        Tab::make('SEO')->schema([
                            Section::make('Dipakai Google dan preview link di WhatsApp / LinkedIn')->schema([
                                TextInput::make('seo_title')->label('Judul halaman')->maxLength(255),
                                Textarea::make('seo_description')->label('Deskripsi')->rows(3),
                                Textarea::make('seo_keywords')->label('Kata kunci')->rows(2),
                            ]),
                        ]),
                    ]),
                ])
                    ->livewireSubmitHandler('save')
                    ->footer([
                        Actions::make([
                            Action::make('save')->label('Simpan perubahan')->submit('save')->keyBindings(['mod+s']),
                        ]),
                    ]),
            ])
            ->record($this->getRecord())
            ->statePath('data');
    }

    public function save(): void
    {
        $record = $this->getRecord();
        $record->fill($this->form->getState())->save();

        $this->form->record($record);

        Notification::make()->success()->title('Perubahan disimpan')->send();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('view')
                ->label('Lihat website')
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray')
                ->url(route('home'), shouldOpenInNewTab: true),
        ];
    }

    private function getRecord(): Profile
    {
        return Profile::query()->first() ?? new Profile;
    }
}

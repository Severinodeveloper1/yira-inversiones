<?php

namespace App\Filament\Resources\Posts\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Detalles del Artículo')
                    ->schema([
                        TextInput::make('title')
                            ->label('Título del Artículo')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($set, $state) => $set('slug', Str::slug($state)))
                            ->maxLength(255),
                        TextInput::make('slug')
                            ->label('Slug / URL Amigable')
                            ->prefix(url('/blog') . '/')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255)
                            ->helperText('Parte final de la URL del artículo. Solo letras minúsculas, números y guiones.'),
                        FileUpload::make('image_path')
                            ->label('Imagen de Portada')
                            ->image()
                            ->directory('blog'),
                        DateTimePicker::make('published_at')
                            ->label('Fecha de Publicación')
                            ->default(now()),
                        Toggle::make('is_published')
                            ->label('¿Publicado?')
                            ->inline(false)
                            ->default(true),
                        RichEditor::make('content')
                            ->label('Contenido del Artículo')
                            ->helperText('Usa los botones H2 y H3 de la barra de herramientas para estructurar los subtítulos del artículo.')
                            ->toolbarButtons([
                                'attachFiles',
                                'blockquote',
                                'bold',
                                'bulletList',
                                'codeBlock',
                                'h2',
                                'h3',
                                'italic',
                                'link',
                                'orderedList',
                                'redo',
                                'strike',
                                'underline',
                                'undo',
                            ])
                            ->required()
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('SEO — Posicionamiento en Google')
                    ->description('Configura cómo aparece este artículo en los resultados de búsqueda de Google. Si los dejas vacíos, se generan automáticamente desde el título y el contenido.')
                    ->collapsed()
                    ->schema([
                        TextInput::make('meta_title')
                            ->label('Título SEO (meta title)')
                            ->placeholder('Ej: Cómo elegir escritorios ergonómicos para tu oficina | YIRA Blog')
                            ->helperText('Máx. 60 caracteres. Aparece como título clickeable en Google.')
                            ->maxLength(60)
                            ->columnSpanFull(),
                        Textarea::make('meta_description')
                            ->label('Meta Descripción')
                            ->placeholder('Ej: Descubre los mejores escritorios ergonómicos para oficina. Guía práctica con consejos de expertos en mobiliario en Lima, Perú.')
                            ->helperText('Máx. 160 caracteres. Texto que aparece bajo el título en Google.')
                            ->maxLength(160)
                            ->rows(3)
                            ->columnSpanFull(),
                        TextInput::make('canonical_url')
                            ->label('URL Canónica (opcional)')
                            ->placeholder('Ej: https://yiraespacios.com/blog/escritorios-ergonomicos-oficina')
                            ->helperText('Déjalo vacío para usar la URL del artículo automáticamente. Úsalo solo si el contenido fue publicado primero en otra URL.')
                            ->url()
                            ->maxLength(500)
                            ->columnSpanFull(),
                        Select::make('meta_robots')
                            ->label('Indexación en Google')
                            ->options([
                                'index, follow'     => 'Indexar (index, follow) — Recomendado',
                                'noindex, follow'   => 'No indexar (noindex, follow) — Ocultar de Google',
                                'noindex, nofollow' => 'No indexar ni seguir links (noindex, nofollow)',
                            ])
                            ->default('index, follow')
                            ->helperText('Controla si Google puede mostrar este artículo en resultados de búsqueda.')
                            ->columnSpanFull(),
                    ])
                    ->columns(1),
            ]);
    }
}

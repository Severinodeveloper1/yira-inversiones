<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Detalles de la Categoría')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nombre de la Categoría')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn($set, $state) => $set('slug', Str::slug($state)))
                            ->maxLength(255),
                        TextInput::make('slug')
                            ->label('Slug / URL Amigable')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        Select::make('type')
                            ->label('Línea de Negocio')
                            ->required()
                            ->options([
                                'hogar' => 'Hogar',
                                'oficina' => 'Oficina',
                                'negocio' => 'Negocio',
                            ])
                            ->default('hogar'),
                        FileUpload::make('image_path')
                            ->label('Imagen Representativa')
                            ->image()
                            ->directory('categories')
                            ->helperText('Opcional. Imagen usada en la grilla de inicio.'),
                        Textarea::make('description')
                            ->label('Descripción')
                            ->columnSpanFull()
                            ->rows(3),
                    ])
                    ->columns(2),

                Section::make('SEO — Posicionamiento en Google')
                    ->description('Configura cómo aparece esta categoría en los resultados de búsqueda de Google.')
                    ->collapsed()
                    ->schema([
                        TextInput::make('meta_title')
                            ->label('Título SEO (meta title)')
                            ->placeholder('Ej: Mesas de Reunión para Oficina | YIRA Espacios Lima')
                            ->helperText('Máx. 60 caracteres. Si se deja vacío, se usa el nombre de la categoría.')
                            ->maxLength(60)
                            ->columnSpanFull(),
                        TextInput::make('meta_description')
                            ->label('Meta Descripción')
                            ->placeholder('Ej: Mesas de reunión con diseño moderno y acabados premium. Fabricación personalizada para oficinas en Lima.')
                            ->helperText('Máx. 160 caracteres. Texto que aparece bajo el título en Google.')
                            ->maxLength(160)
                            ->columnSpanFull(),
                        Textarea::make('seo_text')
                            ->label('Texto SEO de Categoría')
                            ->placeholder('Texto descriptivo visible al inicio de la página de categoría. Ayuda a Google a entender el contenido y mejora el posicionamiento.')
                            ->helperText('1–3 párrafos. No uses el mismo texto en dos categorías distintas.')
                            ->rows(5)
                            ->columnSpanFull(),
                    ])
                    ->columns(1),
            ]);
    }
}

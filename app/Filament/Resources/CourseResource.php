<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CourseResource\Pages;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Src\Infrastructure\Models\CourseModel;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CourseResource extends Resource
{
    protected static ?string $model = CourseModel::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationLabel = 'Courses';
    protected static ?string $pluralLabel = 'Courses';
    protected static ?string $modelLabel = 'Course';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('title')
                ->label('Titre du cours')
                ->required()
                ->maxLength(255),

            Forms\Components\Textarea::make('description')
                ->label('Description')
                ->nullable(),

            Forms\Components\Select::make('teacher_id')
                ->label('Assigner un prof')
                ->searchable()
                ->options(fn () => self::getTeachersOptions())
                ->nullable(),

            Forms\Components\Select::make('status')
                ->label('Statut')
                ->options([
                    'active' => 'Actif',
                    'inactive' => 'Inactif',
                ])
                ->default('inactive')
                ->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Titre')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('teacher_id')
                    ->label('Prof')
                    ->formatStateUsing(function ($state) {
                        if (! $state) return '-';

                        try {
                            $response = Http::timeout(5)->get('http://127.0.0.1:8000/api/admin/teachers');

                            if (! $response->successful()) {
                                return $state;
                            }

                            $teacher = collect($response->json())->firstWhere('id', $state);
                            return $teacher['name'] ?? $state;

                        } catch (\Throwable $e) {
                            return $state;
                        }
                    }),

                Tables\Columns\TextColumn::make('description')
                    ->label('Description Cours'),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->colors([
                        'success' => 'active',
                        'danger' => 'inactive',
                    ]),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y H:i'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    /**
     * Appel API user-service pour récupérer les profs
     */
    protected static function getTeachersOptions(): array
    {
        try {
            $response = Http::timeout(5)->get('http://127.0.0.1:8000/api/admin/teachers');

            if (! $response->successful()) {
                Log::error('Erreur API teachers', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                return [];
            }

            return collect($response->json())
                ->mapWithKeys(fn ($teacher) => [
                    $teacher['id'] => $teacher['name'] ?? $teacher['email']
                ])
                ->toArray();

        } catch (\Throwable $e) {
            Log::error('Exception API teachers', [
                'error' => $e->getMessage(),
            ]);
            return [];
        }
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCourses::route('/'),
            'create' => Pages\CreateCourse::route('/create'),
            'edit' => Pages\EditCourse::route('/{record}/edit'),
        ];
    }
}

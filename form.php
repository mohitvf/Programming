<?php

public static function form(Forms\Form $form): Forms\Form
{
    return $form
        ->schema([
            Card::make()->extraAttributes(['class' => 'gap-0 p-0 m-0'])
                ->schema([
                    Grid::make(2)->extraAttributes(['class' => 'gap-0 p-0 m-0'])
                        ->schema([
                            Placeholder::make('lariot_Dated')
                                ->label('Lariot Dated') 
                                ->content(now()->format('d-M-Y'))
                                ->inlineLabel()
                                ->extraLabelAttributes(['class' => 'text-[10px] p-0 m-0']),

                            Placeholder::make('rate_type')
                                ->label('RATE TYPE')  
                                ->content('FOB/CNF/CIF') 
                                ->inlineLabel()
                                ->extraLabelAttributes(['class' => 'text-[10px] p-0 m-0']),
                        ]),
                    Grid::make(2)->extraAttributes(['class' => 'gap-0 p-0 m-0'])
                        ->schema([
                            Placeholder::make('lariot_no')
                                ->inlineLabel()
                                ->content(89003)
                                ->label('Lariot no./Ref no.')
                                ->extraLabelAttributes(['class' => 'text-[10px] p-0 m-0'])
                                ->extraAttributes(['class' => 'p-0 m-0']),
                            Forms\Components\Group::make()
                                ->schema([
                                    Placeholder::make('truck_number')
                                        ->inlineLabel()
                                        ->label('Truck Number')
                                        ->extraLabelAttributes(['class' => 'text-[10px] p-0 m-0'])
                                        ->extraAttributes(['class' => 'p-0 m-0']),
                                        
                                    Placeholder::make('vessel_number')
                                        ->inlineLabel()
                                        ->label('Vessel Number')
                                        ->extraLabelAttributes(['class' => 'text-[10px] p-0 m-0'])
                                        ->extraAttributes(['class' => 'p-0 m-0']),
                                ])->extraAttributes(['class' => 'table-cell p-0 m-0']),
                        ])->extraAttributes(['class' => 'table-r p-0 m-0']),

                    Grid::make(2)->extraAttributes(['class' => 'gap-0 p-0 m-0'])
                        ->schema([
                            Placeholder::make('lariot_no_2')
                                ->inlineLabel()
                                ->content(89003)
                                ->label('Lariot no./Ref no.')
                                ->extraLabelAttributes(['class' => 'text-[10px] p-0 m-0'])
                                ->extraAttributes(['class' => 'cell-border p-0 m-0']),
                            Forms\Components\Group::make()
                                ->schema([
                                    Placeholder::make('truck_number_2')
                                        ->inlineLabel()
                                        ->label('Truck Number')
                                        ->extraLabelAttributes(['class' => 'text-[10px] p-0 m-0'])
                                        ->extraAttributes(['class' => 'cell-border p-0 m-0']),
                                        
                                    Placeholder::make('vessel_number_2')
                                        ->inlineLabel()
                                        ->label('Vessel Number')
                                        ->extraLabelAttributes(['class' => 'text-[10px] p-0 m-0'])
                                        ->extraAttributes(['class' => 'cell-border p-0 m-0']),
                                ])->extraAttributes(['class' => 'table-cell p-0 m-0']),
                        ]),

                    Grid::make(2)->extraAttributes(['class' => 'gap-0 p-0 m-0'])
                        ->schema([
                            Placeholder::make('lariot_no_3')
                                ->inlineLabel()
                                ->content(89003)
                                ->label('Lariot no./Ref no.')
                                ->extraLabelAttributes(['class' => 'text-[10px] p-0 m-0'])
                                ->extraAttributes(['class' => 'cell-border p-0 m-0']),
                            Forms\Components\Group::make()
                                ->schema([
                                    Placeholder::make('truck_number_3')
                                        ->inlineLabel()
                                        ->label('Truck Number')
                                        ->extraLabelAttributes(['class' => 'text-[10px] p-0 m-0'])
                                        ->extraAttributes(['class' => 'cell-border p-0 m-0']),
                                        
                                    Placeholder::make('vessel_number_3')
                                        ->inlineLabel()
                                        ->label('Vessel Number')
                                        ->extraLabelAttributes(['class' => 'text-[10px] p-0 m-0'])
                                        ->extraAttributes(['class' => 'cell-border p-0 m-0']),
                                ])->extraAttributes(['class' => 'table-cell p-0 m-0']),
                        ]),

                    Grid::make(2)->extraAttributes(['class' => 'gap-0 p-0 m-0'])
                        ->schema([
                            Placeholder::make('lariot_no_4')
                                ->inlineLabel()
                                ->content(89003)
                                ->label('Lariot no./Ref no.')
                                ->extraLabelAttributes(['class' => 'text-[10px] p-0 m-0'])
                                ->extraAttributes(['class' => 'cell-border p-0 m-0']),
                            Forms\Components\Group::make()
                                ->schema([
                                    Placeholder::make('truck_number_4')
                                        ->inlineLabel()
                                        ->label('Truck Number')
                                        ->extraLabelAttributes(['class' => 'text-[10px] p-0 m-0'])
                                        ->extraAttributes(['class' => 'cell-border p-0 m-0']),
                                        
                                    Placeholder::make('vessel_number_4')
                                        ->inlineLabel()
                                        ->label('Vessel Number')
                                        ->extraLabelAttributes(['class' => 'text-[10px] p-0 m-0'])
                                        ->extraAttributes(['class' => 'cell-border p-0 m-0']),
                                ])->extraAttributes(['class' => 'table-cell p-0 m-0']),
                        ]),

                    Grid::make(2)->extraAttributes(['class' => 'gap-0 p-0 m-0'])
                        ->schema([
                            Placeholder::make('lariot_no_5')
                                ->inlineLabel()
                                ->content(89003)
                                ->label('Lariot no./Ref no.')
                                ->extraLabelAttributes(['class' => 'text-[10px] p-0 m-0'])
                                ->extraAttributes(['class' => 'cell-border p-0 m-0']),
                            Forms\Components\Group::make()
                                ->schema([
                                    Placeholder::make('truck_number_5')
                                        ->inlineLabel()
                                        ->label('Truck Number')
                                        ->extraLabelAttributes(['class' => 'text-[10px] p-0 m-0'])
                                        ->extraAttributes(['class' => 'cell-border p-0 m-0']),
                                        
                                    Placeholder::make('vessel_number_5')
                                        ->inlineLabel()
                                        ->label('Vessel Number')
                                        ->extraLabelAttributes(['class' => 'text-[10px] p-0 m-0'])
                                        ->extraAttributes(['class' => 'cell-border p-0 m-0']),
                                ])->extraAttributes(['class' => 'table-cell p-0 m-0']),
                        ]),

                    Grid::make(2)->extraAttributes(['class' => 'gap-0 p-0 m-0'])
                        ->schema([
                            Placeholder::make('lariot_no_6')
                                ->inlineLabel()
                                ->content(89003)
                                ->label('Lariot no./Ref no.')
                                ->extraLabelAttributes(['class' => 'text-[10px] p-0 m-0'])
                                ->extraAttributes(['class' => 'cell-border p-0 m-0']),
                            Forms\Components\Group::make()
                                ->schema([
                                    Placeholder::make('truck_number_6')
                                        ->inlineLabel()
                                        ->label('Truck Number')
                                        ->extraLabelAttributes(['class' => 'text-[10px] p-0 m-0'])
                                        ->extraAttributes(['class' => 'cell-border p-0 m-0']),
                                        
                                    Placeholder::make('vessel_number_6')
                                        ->inlineLabel()
                                        ->label('Vessel Number')
                                        ->extraLabelAttributes(['class' => 'text-[10px] p-0 m-0'])
                                        ->extraAttributes(['class' => 'cell-border p-0 m-0']),
                                ])->extraAttributes(['class' => 'table-cell p-0 m-0']),
                        ]),
                        
                ])->extraAttributes(['class' => 'gap-0 p-0 m-0'])
                ->columnSpan(1),

            // Right Column - Shipping Information
            Card::make()
                ->schema([
                    Placeholder::make('shipping_header')->inlineLabel()
                        ->content('Shipping Information POP UP')
                        ->extraAttributes(['class' => 'font-bold text-lg border-b-2 border-gray-300 pb-2 mb-2']),
                        
                    TextInput::make('sb_oce_no')->inlineLabel()
                        ->label('S&P/OCE no.')
                        ->placeholder('dpiannurric')
                        ->extraLabelAttributes(['class' => 'text-[10px]']),
                        
                    DatePicker::make('sb_oce_date')->inlineLabel()
                        ->label('S&P/OCE Date')
                        ->placeholder('DD/MM/YYYY')
                        ->extraLabelAttributes(['class' => 'text-[10px]']),
                        
                    TextInput::make('custom_value')->inlineLabel()
                        ->label('Custom Value USD')
                        ->numeric()
                        ->extraLabelAttributes(['class' => 'text-[10px]']),
                        
                    TextInput::make('exchange_rate_shipping')->inlineLabel()
                        ->label('EXCHANGE RATE')
                        ->numeric()
                        ->extraLabelAttributes(['class' => 'text-[10px]']),
                        
                    TextInput::make('receipt_port')->inlineLabel()
                        ->label('Receipt Port')
                        ->default('auto directory')
                        ->extraLabelAttributes(['class' => 'text-[10px]']),
                        
                    TextInput::make('assessment_value')->inlineLabel()
                        ->label('ASSEMENT Value')
                        ->numeric()
                        ->extraLabelAttributes(['class' => 'text-[10px]']),
                        
                    TextInput::make('port_loading')->inlineLabel()
                        ->label('PORT OF LOADING')
                        ->default('auto directory')
                        ->extraLabelAttributes(['class' => 'text-[10px]']),
                        
                    TextInput::make('lc_no')->inlineLabel()
                        ->label('LC No.')
                        ->placeholder('dpiannurric')
                        ->extraLabelAttributes(['class' => 'text-[10px]']),
                        
                    TextInput::make('port_discharge')->inlineLabel()
                        ->label('PORT OF DISCHARGE')
                        ->default('auto directory')
                        ->extraLabelAttributes(['class' => 'text-[10px]']),
                        
                    DatePicker::make('lc_date')->inlineLabel()
                        ->label('LC Date')
                        ->placeholder('DD/MM/YYYY')
                        ->extraLabelAttributes(['class' => 'text-[10px]']),
                        
                    TextInput::make('final_destination')->inlineLabel()
                        ->label('FINAL DESTINATION')
                        ->default('auto directory')
                        ->extraLabelAttributes(['class' => 'text-[10px]']),
                        
                    Select::make('origin')->inlineLabel()
                        ->label('ORIGIN')
                        ->options([])
                        ->placeholder('dropdown')
                        ->extraLabelAttributes(['class' => 'text-[10px]']),
                        
                    TextInput::make('permit_no')->inlineLabel()
                        ->label('PERMINT No.')
                        ->placeholder('dpiannurric')
                        ->extraLabelAttributes(['class' => 'text-[10px]']),
                        
                    DatePicker::make('permit_date')->inlineLabel()
                        ->label('PERMIT Date')
                        ->placeholder('DD/MM/YYYY')
                        ->extraLabelAttributes(['class' => 'text-[10px]']),
                        
                    TextInput::make('other_ref_no')->inlineLabel()
                        ->label('OTHER REF No.')
                        ->default('Punnet J')
                        ->extraLabelAttributes(['class' => 'text-[10px]']),
                        
                    TextInput::make('broker')->inlineLabel()
                        ->label('BROKER')
                        ->default('Meredj Mumbai')
                        ->extraLabelAttributes(['class' => 'text-[10px]']),
                ])
                ->columnSpan(1),

            Card::make()
                ->schema([
                    Section::make('Items')
                        ->schema([
                            // Table Header
                            Grid::make(11)
                                ->columns(11)
                                ->schema([
                                   
                                ]),
                            
                            // Item Rows
                            Repeater::make('items')
                                ->schema([
                                    Grid::make(11)
                                        ->columns(11)
                                        ->schema([
                                            TextInput::make('contract_no')
                                                ->columnSpan(1),
                                            TextInput::make('size')
                                                ->default(fn() => rand(0,1) ? '20' : '10')
                                                ->columnSpan(1),
                                            TextInput::make('batch_no')
                                                ->default('Buch 12345')
                                                ->columnSpan(1),
                                            TextInput::make('pcs_unit')
                                                ->columnSpan(1),
                                            TextInput::make('grade_name')
                                                ->default('ALLY CANS')
                                                ->columnSpan(2),
                                            TextInput::make('container_no')
                                                ->default('CONTAINER 12345')
                                                ->columnSpan(1),
                                            TextInput::make('seal_no')
                                                ->default('SEAL1234')
                                                ->columnSpan(1),
                                            TextInput::make('order_wt')
                                                ->numeric()
                                                ->columnSpan(1),
                                            TextInput::make('net_wt')
                                                ->default('19:00')
                                                ->columnSpan(1),
                                            TextInput::make('rate')
                                                ->default('21:00')
                                                ->columnSpan(1),
                                            TextInput::make('amount')
                                                ->default('Auto Calculate')
                                                ->columnSpan(1),
                                        ]),
                                ])
                                ->defaultItems(1)
                                ->columnSpanFull(),
                            
                            // Remarks and Totals
                            Textarea::make('remark')
                                ->label('REMARK')
                                ->extraLabelAttributes(['class' => 'text-[10px]'])
                                ->columnSpanFull(),
                            
                            Split::make([
                                Section::make('Amount Details')
                                    ->schema([
                                        Textarea::make('amount_in_words')
                                            ->label('Amount in Vendor Currency')
                                            ->extraLabelAttributes(['class' => 'text-[10px]']),
                                        Select::make('bank_detail')
                                            ->label('BANK DETAIL')
                                            ->extraLabelAttributes(['class' => 'text-[10px]'])
                                            ->options([]),
                                    ]),
                                
                                Section::make('Weight Summary')
                                    ->schema([
                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('total_gross_wt')
                                                    ->label('Total gross Wt')
                                                    ->extraLabelAttributes(['class' => 'text-[10px]']),
                                                TextInput::make('total_net_wt')
                                                    ->label('Total Net Wt')
                                                    ->extraLabelAttributes(['class' => 'text-[10px]']),
                                            ]),
                                    ]),
                                
                                Section::make('Tax Details')
                                    ->schema([
                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('exp_before_tax')
                                                    ->label('Exp before Tax')
                                                    ->extraLabelAttributes(['class' => 'text-[10px]']),
                                                Select::make('exp_before_tax_ledger')
                                                    ->label('')
                                                    ->options([]),
                                            ]),
                                    ]),
                            ])->from('xs'),
                            
                            Split::make([
                                Section::make()
                                    ->schema([
                                        TextInput::make('total')
                                            ->label('TOTAL')
                                            ->extraLabelAttributes(['class' => 'text-[10px]']),
                                    ]),
                                
                                Section::make()
                                    ->schema([
                                        TextInput::make('vat_amount')
                                            ->label('Vot Amount')
                                            ->default('Auto Calculate')
                                            ->extraLabelAttributes(['class' => 'text-[10px]']),
                                    ]),
                                
                                Section::make()
                                    ->schema([
                                        TextInput::make('exp_after_tax')
                                            ->label('Exp after Tax')
                                            ->extraLabelAttributes(['class' => 'text-[10px]']),
                                    ]),
                                
                                Section::make()
                                    ->schema([
                                        Select::make('exp_after_tax_ledger')
                                            ->label('')
                                            ->options([]),
                                    ]),
                                
                                Section::make()
                                    ->schema([
                                        TextInput::make('total_value')
                                            ->label('TOTAL Value')
                                            ->default('Auto Calculate')
                                            ->extraLabelAttributes(['class' => 'text-[10px]']),
                                    ]),
                            ])->from('xs'),
                        ]),
                ])->extraAttributes(['class' => 'p-0 m-0'])
                ->columnSpan(2),
        ]);
}
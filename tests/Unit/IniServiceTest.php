<?php

use App\Services\IniService;
use FeWeDev\Base\Arrays;
use Illuminate\Console\OutputStyle;

test(
    'Service can prepare an INI file from a configuration array',
    function () {
        try {
            $output = Mockery::mock(OutputStyle::class);
        } catch (Throwable $exception) {
            \PHPUnit\Framework\Assert::fail($exception->getMessage());
        }

        $iniService = new IniService(new Arrays());

        try {
            $result = $iniService->getOutput(
                [
                    'key-1' => 'value-1',
                    'key-2' => 'value-2',
                    'key-3' => [
                        0 => 'value-3',
                        1 => 'value-4',
                    ],
                    'section-1' => [
                        'key-1-1' => 'value-1-1',
                        'key-1-2' => 'value-1-2',
                        'key-1-3' => [
                            0 => 'value-1-3',
                            1 => 'value-1-4',
                        ]
                    ],
                    'section-2' => [
                        'key-2-1' => 'value-2-1',
                        'key-2-2' => 'value-2-2',
                        'subsection-2-1' => [
                            'key-2-1-1' => 'value-2-1-1',
                            'key-2-1-2' => 'value-2-1-2',
                        ],
                        'subsection-2-2' => [
                            'key-2-2-1' => 'value-2-2-1',
                        ]
                    ]
                ]
            );
        } catch (\Matomo\Ini\IniWritingException $exception) {
            \PHPUnit\Framework\Assert::fail($exception->getMessage());
        }

        expect($result)->toBeString()->and($result)->toEqual(
            'key-1 = "value-1"
key-2 = "value-2"
key-3[] = "value-3"
key-3[] = "value-4"
[section-1]
key-1-1 = "value-1-1"
key-1-2 = "value-1-2"
key-1-3[] = "value-1-3"
key-1-3[] = "value-1-4"
[section-2]
key-2-1 = "value-2-1"
key-2-2 = "value-2-2"
subsection-2-1[key-2-1-1] = "value-2-1-1"
subsection-2-1[key-2-1-2] = "value-2-1-2"
subsection-2-2[key-2-2-1] = "value-2-2-1"'
        );

        $output->expects('writeln');
        try {
            $iniService->output(
                $output,
                [
                    'key-1' => 'value-1',
                    'key-2' => 'value-2',
                    'key-3' => [
                        0 => 'value-3',
                        1 => 'value-4',
                    ],
                    'section-1' => [
                        'key-1-1' => 'value-1-1',
                        'key-1-2' => 'value-1-2',
                        'key-1-3' => [
                            0 => 'value-1-3',
                            1 => 'value-1-4',
                        ]
                    ],
                    'section-2' => [
                        'key-2-1' => 'value-2-1',
                        'key-2-2' => 'value-2-2',
                        'subsection-2-1' => [
                            'key-2-1-1' => 'value-2-1-1',
                            'key-2-1-2' => 'value-2-1-2',
                        ],
                        'subsection-2-2' => [
                            'key-2-2-1' => 'value-2-2-1',
                        ]
                    ]
                ]
            );
        } catch (\Matomo\Ini\IniWritingException $exception) {
            \PHPUnit\Framework\Assert::fail($exception->getMessage());
        }
    }
);

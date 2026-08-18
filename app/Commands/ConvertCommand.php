<?php

namespace App\Commands;

use App\Services\ConfigService;
use App\Services\IniService;
use App\Services\JsonService;
use FeWeDev\Base\Variables;
use Matomo\Ini\IniWritingException;

class ConvertCommand extends BaseCommand
{
    public function __construct(
        Variables $variables,
        protected JsonService $jsonService,
        protected ConfigService $configService,
        protected IniService $iniService
    ) {
        parent::__construct($variables);
    }

    protected function getCommandName(): string
    {
        return 'convert';
    }

    protected function getCommandDescription(): string
    {
        return 'Convert a JSON file to a INI file.';
    }

    protected function getCommandParameters(): array
    {
        return [
            $this->prepareInputOption(
                'file',
                'The JSON configuration file.',
                false
            ),
            $this->prepareInputOption(
                'key',
                'The key to extract from the JSON file. Can be repeated multiple times to extract multiple keys.',
                true
            ),
            $this->prepareInputOption(
                'output',
                'The generated INI file.',
                false
            ),
        ];
    }

    /**
     * @throws IniWritingException
     */
    protected function executeCommand(): int
    {
        $file = $this->getRequiredOption('file', 'No file to process specified!');

        $config = $this->jsonService->load($this->getOutput(), $file);

        $keys = $this->getOptionList('key');

        $config = $this->configService->extractConfig($config, $keys);

        $output = $this->getOption('output');

        if (null === $output) {
            $this->iniService->output($this->getOutput(), $config);
        } else {
            $this->iniService->save($this->getOutput(), $output, $config);
        }

        return self::SUCCESS;
    }
}

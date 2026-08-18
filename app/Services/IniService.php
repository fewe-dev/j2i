<?php

declare(strict_types=1);

namespace App\Services;

use FeWeDev\Base\Arrays;
use Illuminate\Console\OutputStyle;
use Matomo\Ini\IniWriter;
use Matomo\Ini\IniWritingException;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * @author      Andreas Knollmann
 * @copyright   2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */
class IniService
{
    public function __construct(protected Arrays $arrays) {}

    /**
     * @param array<mixed> $config
     *
     * @throws IniWritingException
     */
    public function output(OutputStyle $output, array $config): void
    {
        $output->writeln($this->getOutput($config));
    }

    /**
     * @param array<mixed> $config
     *
     * @throws IniWritingException
     */
    public function save(OutputStyle $output, string $file, array $config): void
    {
        $output->writeln(sprintf('Saving file: %s', $file), OutputInterface::VERBOSITY_VERBOSE);

        if (!file_put_contents($file, $this->getOutput($config).PHP_EOL, LOCK_EX)) {
            throw new IniWritingException(sprintf('Impossible to write to file %s', $file));
        }
    }

    /**
     * @param array<mixed> $config
     *
     * @throws IniWritingException
     */
    public function getOutput(array $config): string
    {
        $output = '';

        $writer = new IniWriter();

        foreach ($config as $key => $value) {
            if (is_array($value) && $this->arrays->isAssociative($value)) {
                $output .= trim($writer->writeToString([$key => $value]));
            } else {
                $iniResult = preg_replace(
                    '/^\[output\]\n/',
                    '',
                    trim($writer->writeToString(['output' => [$key => $value]]))
                );

                if (null !== $iniResult) {
                    $output .= trim($iniResult);
                }
            }

            $output .= PHP_EOL;
        }

        return trim($output);
    }
}

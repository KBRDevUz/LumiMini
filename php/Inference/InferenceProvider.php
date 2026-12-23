<?php
declare(strict_types=1);
namespace LumiMini\Inference;
interface InferenceProvider { /** @param list<array{role: string, content: string}> $messages */ public function generate(array $messages): string; }

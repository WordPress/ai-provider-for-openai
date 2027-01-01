<?php

declare(strict_types=1);

namespace WordPress\OpenAiAiProvider\Tests\Models;

use PHPUnit\Framework\TestCase;
use WordPress\AiClient\Common\Exception\RuntimeException;
use WordPress\OpenAiAiProvider\Models\RealtimeSpeech;

class RealtimeSpeechTest extends TestCase
{
    public function testOrderedChunksOnlyReturnAudioOnCompletion(): void
    {
        $request = json_decode(RealtimeSpeech::request('Hello', 'alloy'), true);
        self::assertSame('response.create', $request['type']);
        self::assertSame('Hello', $request['response']['input'][0]['content'][0]['text']);
        self::assertSame('alloy', $request['response']['audio']['output']['voice']);
        $speech = new RealtimeSpeech();
        foreach (["\x00\x01", "\x02\x03"] as $part) {
            $value = $speech->consume(['type' => 'response.output_audio.delta', 'delta' => base64_encode($part)]);
            self::assertNull($value);
        }
        $audio = $speech->consume(['type' => 'response.done', 'response' => ['status' => 'completed']]);
        self::assertSame("RIFF", substr($audio, 0, 4));
        self::assertSame(24000, unpack('V', substr($audio, 24, 4))[1]);
        self::assertSame("\x00\x01\x02\x03", substr($audio, 44));
    }

    /** @dataProvider invalidEvents */
    public function testNoPartialResult(array $event): void
    {
        $this->expectException(RuntimeException::class);
        (new RealtimeSpeech())->consume($event);
    }

    public static function invalidEvents(): array
    {
        return [
            [['type' => 'error']],
            [['type' => 'response.output_audio.delta', 'delta' => '**']],
            [['type' => 'response.done', 'response' => ['status' => 'incomplete']]],
            [['type' => 'response.done', 'response' => ['status' => 'completed']]],
        ];
    }
}

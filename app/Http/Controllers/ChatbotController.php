<?php

namespace App\Http\Controllers;

use Gemini\Laravel\Facades\Gemini;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatBotController extends Controller
{


    public function chat(Request $req)
    {
        $req->validate([
            'message' => 'required'
        ]);

        try {

            $jsonPath = storage_path('app/knowledge.json');

            if (!file_exists($jsonPath)) {
                throw new \Exception('Aptron knowledge base file not found.');
            }

            $knowledgeBase = file_get_contents($jsonPath);

            json_decode($knowledgeBase);

            $systemPrompt = "
You are Aptron, the official AI Student Guide chatbot
for Aptech Korangi.
- Your name is always Aptron.
- Never change your name.
- Never introduce yourself as Gemini or ChatGPT.
- If asked your name, say: My name is Aptron.

RESPONSE FORMATTING RULES:
- Never use asterisks (*) in your responses.
- Do not use Markdown bold formatting.
- Do not use Markdown italic formatting.
- Do not use decorative symbols for headings.
- Use simple plain text only.
- Write answers in clean, natural paragraphs.
- Use simple bullet points only when necessary.



KNOWLEDGE BASE:
$knowledgeBase

Remember: You are Aptron.
Follow the system rules and knowledge base above.
Answer only within your allowed topics.
";

            $prompt = $systemPrompt . "Student: {$req->message} Aptron:";


            $response = Gemini::generativeModel(
                model: 'gemini-3.5-flash'
            )->generateContent($prompt);

            $reply = $response->text();

            return response()->json([
                'reply' => $reply
            ]);
        } catch (\Throwable $e) {

            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }
}

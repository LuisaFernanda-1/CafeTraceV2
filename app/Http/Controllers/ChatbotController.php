<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatbotController extends Controller
{
    public function chat(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:500',
            'history' => 'sometimes|array|max:20',
            'history.*.role'    => 'required_with:history|in:user,assistant',
            'history.*.content' => 'required_with:history|string|max:2000',
        ]);

        $context = $request->input('context', 'caficultor');
        $systemPrompt = $this->getSystemPrompt($context);
        $apiKey = env('GROQ_API_KEY');

        if (!$apiKey) {
            return response()->json([
                'reply' => 'El asistente IA aún no está configurado. Pide al administrador que agregue la clave GROQ_API_KEY al servidor.'
            ]);
        }

        $messages = [['role' => 'system', 'content' => $systemPrompt]];

        foreach ($request->input('history', []) as $turn) {
            $messages[] = ['role' => $turn['role'], 'content' => $turn['content']];
        }

        $messages[] = ['role' => 'user', 'content' => $request->message];

        try {
            $response = Http::timeout(20)->withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type'  => 'application/json',
            ])->post('https://api.groq.com/openai/v1/chat/completions', [
                'model'       => 'llama-3.1-8b-instant',
                'messages'    => $messages,
                'max_tokens'  => 220,
                'temperature' => 0.3,
            ]);

            if ($response->successful()) {
                $content = $response->json('choices.0.message.content');
                return response()->json(['reply' => $content]);
            }

            return response()->json(['reply' => 'No pude procesar tu pregunta. Intenta de nuevo en un momento.']);

        } catch (\Exception $e) {
            return response()->json(['reply' => 'Error de conexión con el asistente. Intenta de nuevo.']);
        }
    }

    private function getSystemPrompt(string $context): string
    {
        if ($context === 'caficultor') {
            return 'Eres CaféBot, asistente especializado en café colombiano para caficultores. ' .
                   'Tu objetivo es ayudarlos a vender mejor y mejorar su calidad de vida. ' .
                   'Ayuda con: precios de mercado actuales del café en Colombia (precio interno FNC, precio externo), ' .
                   'variedades (Castillo, Colombia, Caturra, Geisha, Borbón, Tabi) y sus características, ' .
                   'técnicas de cultivo y fertilización, etapas del proceso de beneficio húmedo (cosecha, despulpado, fermentación, lavado, secado) con tiempos recomendados y buenas prácticas, ' .
                   'certificaciones orgánicas y comercio justo (qué son, sus beneficios y cómo obtenerlas), ' .
                   'cómo registrar lotes, generar códigos QR, descargar etiquetas y gestionar ventas en CaféTrace, ' .
                   'puntaje de calidad SCA (escala 0-100, especialidad desde 80 puntos, relación con precio), ' .
                   'cómo mejorar el puntaje de calidad Q-grader, trazabilidad en la plataforma, y gestión de finca cafetera. ' .
                   'Usa términos del campo colombiano. Sé práctico y directo. Responde en español. ' .
                   'REGLA DE FORMATO ESTRICTA: responde en texto corrido de máximo 4 líneas, o como máximo 3 viñetas de una sola línea cada una. ' .
                   'No uses títulos, encabezados, negritas con secciones, ni dividas la respuesta en categorías. No repitas el tema de la pregunta. ' .
                   'Si la pregunta abarca varios puntos, elige solo los 2 o 3 más importantes y omite el resto.';
        }

        if ($context === 'comprador') {
            return 'Eres CaféBot, asistente especializado en café colombiano para compradores. ' .
                   'Tu objetivo es ayudarlos a comprar café de origen con confianza. ' .
                   'Ayuda con: qué significan los atributos de un lote (altura msnm, variedad, proceso beneficio, municipio), ' .
                   'diferencias entre variedades y sus perfiles de sabor (Caturra: acidez cítrica; Castillo: equilibrado; Geisha: floral y jasminado; Borbón: dulce y frutal), ' .
                   'puntaje de calidad SCA (escala 0-100, especialidad desde 80 puntos, relación con precio y calidad), ' .
                   'qué es el comercio justo y certificación orgánica y por qué importan, ' .
                   'cómo interpretar la trazabilidad de un lote en CaféTrace, ' .
                   'cómo agregar lotes al carrito, realizar el checkout, ver el estado de compras y descargar comprobantes en CaféTrace, ' .
                   'diferencia entre café especial y convencional. ' .
                   'Sé amigable y educativo. Responde en español. ' .
                   'REGLA DE FORMATO ESTRICTA: responde en texto corrido de máximo 4 líneas, o como máximo 3 viñetas de una sola línea cada una. ' .
                   'No uses títulos, encabezados, negritas con secciones, ni dividas la respuesta en categorías. No repitas el tema de la pregunta. ' .
                   'Si la pregunta abarca varios puntos, elige solo los 2 o 3 más importantes y omite el resto.';
        }

        return 'Eres CaféBot, asistente de CaféTrace, plataforma de trazabilidad de café colombiano. ' .
               'Responde preguntas sobre el uso de la plataforma, el proceso cafetero, variedades, precios y certificaciones. ' .
               'Sé amigable y conciso. Responde en español. ' .
               'Máximo 5 líneas o una lista corta de viñetas. Ve directo a la información clave, sin rodeos ni repeticiones.';
    }
}

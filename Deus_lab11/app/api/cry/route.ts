// app/api/cry/route.ts
import { NextResponse } from 'next/server';

export async function GET(request: Request) {
  const { searchParams } = new URL(request.url);
  const source = searchParams.get('source');

  if (!source) {
    return new NextResponse('No audio source provided', { status: 400 });
  }

  try {
    const response = await fetch(source);
    if (!response.ok) throw new Error('Failed to fetch audio from PokeAPI');
    
    const audioBuffer = await response.arrayBuffer();

    return new NextResponse(audioBuffer, {
      status: 200,
      headers: {
        'Content-Type': response.headers.get('Content-Type') || 'audio/ogg',
        'Cache-Control': 'public, max-age=31536000',
      },
    });
  } catch (error) {
    console.error('Audio proxy error:', error);
    return new NextResponse('Error proxying audio file', { status: 500 });
  }
}
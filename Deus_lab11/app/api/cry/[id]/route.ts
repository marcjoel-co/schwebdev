export async function GET(
  request: Request,
  { params }: { params: { id: string } }
) {
  const id = params.id
  const pokemonName = await getPokemonName(id)

  // Try multiple audio sources for battle cry
  const audioSources = [
    // Bulbapedia official audio cries (most reliable)
    `https://bulbapedia.bulbagarden.net/wiki/File:Cry-${pokemonName}.ogg`,
    // PokeAPI cries GitHub (official)
    `https://github.com/PokeAPI/cries/raw/main/cries/pokemon/other/latest/${id}.ogg`,
    `https://github.com/PokeAPI/cries/raw/main/cries/pokemon/other/legacy/${id}.wav`,
    // Veekun
    `https://veekun.com/dex/media/pokemon/cries/${id}.wav`,
    // Fallback: attempt to use raw.githubusercontent.com with proper path
    `https://cdn.jsdelivr.net/gh/PokeAPI/cries@main/cries/pokemon/other/latest/${id}.ogg`,
  ]

  for (const source of audioSources) {
    try {
      const response = await fetch(source, {
        headers: {
          'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
        }
      })
      
      if (response.ok && response.status === 200) {
        const buffer = await response.arrayBuffer()
        if (buffer.byteLength > 0) {
          const contentType = source.includes('.ogg') ? 'audio/ogg' : 'audio/wav'
          
          return new Response(buffer, {
            status: 200,
            headers: {
              'Content-Type': contentType,
              'Cache-Control': 'public, max-age=31536000',
              'Access-Control-Allow-Origin': '*',
            },
          })
        }
      }
    } catch (error) {
      console.log(`Failed to fetch from ${source}`)
      continue
    }
  }

  // If all sources fail, return a user-friendly error
  return new Response(
    JSON.stringify({ error: 'Battle cry audio not available for this Pokémon' }),
    {
      status: 404,
      headers: { 'Content-Type': 'application/json' },
    }
  )
}

// Helper function to get Pokemon name
async function getPokemonName(id: string): Promise<string> {
  try {
    const response = await fetch(`https://pokeapi.co/api/v2/pokemon/${id}`)
    if (response.ok) {
      const data = await response.json()
      return data.name
    }
  } catch (error) {
    console.log('Could not fetch Pokemon name')
  }
  return ''
}



'use client'

import { useEffect, useState } from 'react'
import Link from 'next/link'
import Image from 'next/image'
import { useParams } from 'next/navigation'

interface PokemonDetail {
  id: number
  name: string
  height: number
  weight: number
  image: string
  url: string
  sprites: any
  types: string[]        
  description: string    
  category: string       
  cries?: {
    latest?: string
    legacy?: string
  }
}

// Color dictionary mapping for authentic regional type UI highlights
const TYPE_COLORS: Record<string, string> = {
  normal: '#A8A77A', fire: '#EE8130', water: '#6390F0', electric: '#F7D02C',
  grass: '#7AC74C', ice: '#96D9D6', fighting: '#C22E28', poison: '#A33EA1',
  ground: '#E2BF65', flying: '#A98FF3', psychic: '#F95587', bug: '#A6B91A',
  rock: '#B6A136', ghost: '#735797', dragon: '#6F35FC', steel: '#B7B7CE',
  fairy: '#D685AD', dark: '#705746'
}

export default function PokemonDetail() {
  const params = useParams()
  const id = params.id as string
  const [pokemon, setPokemon] = useState<PokemonDetail | null>(null)
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState('')
  const [isPlaying, setIsPlaying] = useState(false)
  const [spriteVariant, setSpriteVariant] = useState('front_default')

  useEffect(() => {
    if (id) {
      fetchPokemonDetail()
    }
  }, [id])

  const fetchPokemonDetail = async () => {
    try {
      setLoading(true)
      
      const [pokemonRes, speciesRes] = await Promise.all([
        fetch(`https://pokeapi.co/api/v2/pokemon/${id}`),
        fetch(`https://pokeapi.co/api/v2/pokemon-species/${id}`)
      ])

      if (!pokemonRes.ok || !speciesRes.ok) {
        throw new Error('Could not resolve Pokémon data resource strings.')
      }

      const data = await pokemonRes.json()
      const speciesData = await speciesRes.json()

      const mappedTypes = data.types.map((t: any) => t.type.name)

      const englishFlavor = speciesData.flavor_text_entries.find(
        (entry: any) => entry.language.name === 'en'
      )
      const cleanedDescription = englishFlavor
        ? englishFlavor.flavor_text.replace(/[\f\n\r]/g, ' ')
        : 'No entry logs found for this specimen.'

      const englishGenus = speciesData.genera.find(
        (g: any) => g.language.name === 'en'
      )
      const categoryText = englishGenus ? englishGenus.genus : 'Unknown Pokémon'

      setPokemon({
        id: data.id,
        name: data.name,
        height: data.height,
        weight: data.weight,
        image: data.sprites.other['official-artwork'].front_default,
        url: `https://pokeapi.co/api/v2/pokemon/${id}/`,
        sprites: data.sprites,
        types: mappedTypes,
        description: cleanedDescription,
        category: categoryText, 
        cries: data.cries,
      })
      setError('')
    } catch (err) {
      setError('Failed to fetch Pokémon details. Please try again.')
      console.error(err)
    } finally {
      setLoading(false)
    }
  }

  const playCry = async () => {
    if (!pokemon?.cries) {
      console.warn('No cry audio available for this Pokémon')
      setIsPlaying(false)
      return
    }

    try {
      setIsPlaying(true)
      const audioSources = []
      
      if (pokemon.cries.latest) audioSources.push(pokemon.cries.latest)
      if (pokemon.cries.legacy) audioSources.push(pokemon.cries.legacy)

      let audioPlayed = false
      
      for (const source of audioSources) {
        try {
          const proxyUrl = `/api/cry?source=${encodeURIComponent(source)}`
          const audio = new Audio(proxyUrl)
          audio.volume = 0.3
          
          audio.onended = () => setIsPlaying(false)
          audio.onerror = () => {
            if (!audioPlayed) console.log(`Failed with ${source}, trying next...`)
          }
          
          const playPromise = audio.play()
          if (playPromise !== undefined) {
            await playPromise
            audioPlayed = true
            break
          }
        } catch (err) {
          console.log(`Audio source failed: ${source}`, err)
          continue
        }
      }

      if (!audioPlayed) {
        setIsPlaying(false)
        console.warn('Could not load battle cry audio.')
      }
    } catch (err) {
      setIsPlaying(false)
      console.error('Error playing cry:', err)
    }
  }

  const getSprite = (variant: string) => {
    if (!pokemon?.sprites) return null
    return pokemon.sprites[variant] || null
  }

  const currentSprite = getSprite(spriteVariant)

  if (loading) {
    return <div className="loading">Loading System Diagnostics...</div>
  }

  if (error || !pokemon) {
    return (
      <div>
        <Link href="/" className="back-button">← Back to List</Link>
        <div style={{ color: '#ff6b6b', textAlign: 'center', padding: '2rem' }}>{error || 'Pokémon not found'}</div>
      </div>
    )
  }

  const primaryType = pokemon.types[0] || 'normal'
  const themeColor = TYPE_COLORS[primaryType]

  // Pluralized 'footprints' maps directly to the active PokeAPI assets database branch
  const footprintUrl = pokemon.id <= 649 
    ? `https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/footprints/${pokemon.id}.png`
    : null;

  return (
    <div style={{ maxWidth: '700px', margin: '0 auto', padding: '1rem' }}>
      <Link href="/" className="back-button" style={{ textDecoration: 'none', color: '#aaa', fontSize: '0.9rem', display: 'inline-block', marginBottom: '1rem' }}>
        ← Back to Database Index
      </Link>

      {/* Main Poke-Card Container with Dynamic Glassmorphism and Neon Type Borders */}
      <div className="pokemon-detail" style={{ 
        background: 'linear-gradient(145deg, #18181c 0%, #0e0e11 100%)',
        borderRadius: '24px',
        border: `2px solid ${themeColor}40`,
        boxShadow: `0 12px 36px rgba(0, 0, 0, 0.6), 0 0 20px ${themeColor}15`,
        padding: '2rem',
        color: '#f1f1f5'
      }}>
        
        {/* Header Module */}
        <div className="detail-header" style={{ display: 'grid', gridTemplateColumns: '1fr 1.2fr', gap: '2rem', marginBottom: '2rem' }}>
          
          {/* Display Viewport Layer */}
          <div className="detail-image-section" style={{ display: 'flex', flexDirection: 'column', alignItems: 'center' }}>
            <div className="detail-image-artwork" style={{ 
              background: 'radial-gradient(circle, rgba(255,255,255,0.03) 0%, rgba(0,0,0,0.2) 100%)',
              border: '1px solid rgba(255,255,255,0.06)',
              borderRadius: '16px',
              padding: '1rem',
              width: '100%',
              display: 'flex',
              justifyContent: 'center',
              position: 'relative'
            }}>
              <Image src={pokemon.image} alt={pokemon.name} width={220} height={220} priority />
            </div>
            
            <button onClick={playCry} className="cry-button" disabled={isPlaying} style={{ 
              marginTop: '1rem', width: '100%', padding: '0.6rem', border: 'none', borderRadius: '8px',
              background: `linear-gradient(135deg, ${themeColor}bf 0%, ${themeColor} 100%)`,
              color: '#000', fontWeight: 'bold', fontSize: '0.85rem', cursor: 'pointer', transition: 'all 0.2s',
              boxShadow: `0 4px 12px ${themeColor}33`
            }}>
              {isPlaying ? '🔊 Synchronizing...' : '🔊 Audio Battle Cry'}
            </button>
          </div>
          
          {/* Information Terminal Panel */}
          <div className="detail-info" style={{ display: 'flex', flexDirection: 'column', justifyContent: 'center' }}>
            <span style={{ fontFamily: 'monospace', color: themeColor, fontWeight: 'bold', fontSize: '1.1rem', letterSpacing: '1px' }}>
              #{String(pokemon.id).padStart(3, '0')}
            </span>
            <h1 style={{ textTransform: 'capitalize', margin: '0.2rem 0 0.5rem 0', fontSize: '2.2rem', fontWeight: '800', letterSpacing: '-0.5px' }}>
              {pokemon.name}
            </h1>
            
            <p style={{ margin: 0, fontSize: '1rem', opacity: 0.85, fontStyle: 'italic', color: '#e4e4e7' }}>
              The {pokemon.category}
            </p>
            
            {/* Integrated Elemental Badges */}
            <div className="pokemon-types" style={{ display: 'flex', gap: '0.5rem', marginTop: '1rem', marginBottom: '1.25rem' }}>
              {pokemon.types.map((type) => (
                <span key={type} style={{ 
                  background: TYPE_COLORS[type] || '#777',
                  color: '#fff', fontSize: '0.75rem', fontWeight: 'bold', textTransform: 'uppercase',
                  padding: '0.3rem 0.8rem', borderRadius: '6px', letterSpacing: '0.5px',
                  boxShadow: '0 2px 6px rgba(0,0,0,0.2)'
                }}>
                  {type}
                </span>
              ))}
            </div>

            {/* Field Report Module */}
            <div style={{ padding: '1rem', backgroundColor: 'rgba(0,0,0,0.3)', borderRadius: '12px', borderLeft: `3px solid ${themeColor}` }}>
              <h3 style={{ fontSize: '0.75rem', color: themeColor, textTransform: 'uppercase', letterSpacing: '1px', margin: '0 0 0.4rem 0' }}>
                Hardware Biology Log
              </h3>
              <p style={{ fontSize: '0.88rem', lineHeight: '1.5', color: '#d4d4d8', margin: 0 }}>{pokemon.description}</p>
            </div>
          </div>
        </div>

        {/* In-Game Hardware Emulation Module */}
        <div className="sprites-section" style={{ background: 'rgba(0,0,0,0.2)', padding: '1.25rem', borderRadius: '16px', marginBottom: '1.5rem', border: '1px solid rgba(255,255,255,0.03)' }}>
          <h3 style={{ margin: '0 0 1rem 0', fontSize: '0.9rem', color: '#999', textTransform: 'uppercase', letterSpacing: '0.5px' }}>Sprite Core Architecture</h3>
          <div className="sprite-variants" style={{ display: 'flex', alignItems: 'center', justifyContent: 'space-around', flexWrap: 'wrap', gap: '1rem' }}>
            {currentSprite && (
              <div className="sprite-display" style={{ background: 'rgba(0,0,0,0.4)', borderRadius: '12px', padding: '0.5rem', border: '1px solid rgba(255,255,255,0.05)' }}>
                <Image src={currentSprite} alt={`${pokemon.name} sprite`} width={120} height={120} className="in-game-sprite" style={{ imageRendering: 'pixelated' }} />
              </div>
            )}
            <div className="sprite-buttons" style={{ display: 'grid', gridTemplateColumns: '1fr 1fr', gap: '0.5rem' }}>
              {['front_default', 'back_default', 'front_shiny', 'back_shiny'].map((variant) => {
                const label = variant.replace('_default', '').replace('_', ' ');
                const exists = getSprite(variant);
                return (
                  <button key={variant} onClick={() => setSpriteVariant(variant)} disabled={!exists} style={{
                    padding: '0.5rem 0.75rem', borderRadius: '6px', border: '1px solid rgba(255,255,255,0.08)',
                    background: spriteVariant === variant ? '#fff' : 'rgba(255,255,255,0.04)',
                    color: spriteVariant === variant ? '#000' : '#ccc',
                    fontSize: '0.75rem', fontWeight: 'bold', textTransform: 'capitalize', cursor: exists ? 'pointer' : 'not-allowed', opacity: exists ? 1 : 0.3
                  }}>
                    {label}
                  </button>
                )
              })}
            </div>
          </div>
        </div>

        {/* Metrics Grid with Aligned Footprint Block */}
        <div className="detail-stats" style={{ display: 'flex', alignItems: 'center', justifyContent: 'space-between', gap: '2rem', background: 'rgba(255,255,255,0.02)', padding: '1.25rem 1.5rem', borderRadius: '16px', border: '1px solid rgba(255,255,255,0.04)' }}>
          
          <div style={{ flex: 1, display: 'flex', flexDirection: 'column', gap: '0.75rem' }}>
            <div style={{ display: 'flex', justifyContent: 'space-between', borderBottom: '1px solid rgba(255,255,255,0.05)', paddingBottom: '0.5rem' }}>
              <span className="stat-label" style={{ color: '#aaa', fontWeight: '600' }}>Height Index:</span>
              <span className="stat-value" style={{ fontFamily: 'monospace', fontWeight: 'bold' }}>{(pokemon.height / 10).toFixed(1)} m</span>
            </div>
            <div style={{ display: 'flex', justifyContent: 'space-between' }}>
              <span className="stat-label" style={{ color: '#aaa', fontWeight: '600' }}>Weight Metric:</span>
              <span className="stat-value" style={{ fontFamily: 'monospace', fontWeight: 'bold' }}>{(pokemon.weight / 10).toFixed(1)} kg</span>
            </div>
          </div>

          {/* Footprint UI Block panel */}
          <div style={{ 
            display: 'flex', flexDirection: 'column', alignItems: 'center', justifyContent: 'center',
            backgroundColor: 'rgba(0, 0, 0, 0.4)', borderRadius: '12px', width: '80px', height: '80px',
            border: '1px solid rgba(255, 255, 255, 0.08)', flexShrink: 0
          }}>
            {footprintUrl ? (
              <img src={footprintUrl} alt="footprint" style={{ 
                width: '40px', height: '40px', objectFit: 'contain', imageRendering: 'pixelated',
                filter: 'invert(1) brightness(2)' 
              }} onError={(e) => {
                e.currentTarget.style.display = 'none';
                const sibling = e.currentTarget.nextElementSibling as HTMLElement;
                if (sibling) sibling.style.display = 'block';
              }} />
            ) : null}
            <span style={{ display: footprintUrl ? 'none' : 'block', fontSize: '1.4rem', opacity: 0.15 }}>🐾</span>
            <span style={{ fontSize: '8px', color: '#666', marginTop: '4px', textTransform: 'uppercase', fontWeight: 'bold', letterSpacing: '0.5px' }}>
              Footprint
            </span>
          </div>

        </div>

        {/* Navigation Core Matrix */}
        <div className="navigation-controls" style={{ display: 'flex', justifyContent: 'space-between', marginTop: '2rem' }}>
          {pokemon.id > 1 ? (
            <Link href={`/pokemon/${pokemon.id - 1}`} className="nav-button" style={{ textDecoration: 'none', padding: '0.6rem 1.2rem', borderRadius: '8px', background: 'rgba(255,255,255,0.05)', color: '#fff', fontSize: '0.85rem', fontWeight: 'bold', border: '1px solid rgba(255,255,255,0.08)' }}>
              ← Previous Entry
            </Link>
          ) : <button style={{ opacity: 0.3, padding: '0.6rem 1.2rem', borderRadius: '8px', background: 'rgba(255,255,255,0.02)', color: '#666', border: '1px solid transparent' }} disabled>← Previous Entry</button>}
          
          {pokemon.id < 809 ? (
            <Link href={`/pokemon/${pokemon.id + 1}`} className="nav-button" style={{ textDecoration: 'none', padding: '0.6rem 1.2rem', borderRadius: '8px', background: 'rgba(255,255,255,0.05)', color: '#fff', fontSize: '0.85rem', fontWeight: 'bold', border: '1px solid rgba(255,255,255,0.08)' }}>
              Next Entry →
            </Link>
          ) : <button style={{ opacity: 0.3, padding: '0.6rem 1.2rem', borderRadius: '8px', background: 'rgba(255,255,255,0.02)', color: '#666', border: '1px solid transparent' }} disabled>Next Entry →</button>}
        </div>

      </div>
    </div>
  )
}
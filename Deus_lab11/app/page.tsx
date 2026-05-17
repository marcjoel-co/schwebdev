'use client'

import { useEffect, useState } from 'react'
import Link from 'next/link'
import Image from 'next/image'

interface Pokemon {
  id: number
  name: string
  url: string
  image: string
}

const ITEMS_PER_PAGE = 20
const GEN7_MAX = 809 

export default function Home() {
  const [allPokemon, setAllPokemon] = useState<Pokemon[]>([])
  const [filteredPokemon, setFilteredPokemon] = useState<Pokemon[]>([])
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState('')
  const [currentPage, setCurrentPage] = useState(1)
  const [searchQuery, setSearchQuery] = useState('')

  useEffect(() => {
    fetchInitialList()
  }, [])

  useEffect(() => {
    if (searchQuery.trim() === '') {
      setFilteredPokemon(allPokemon)
    } else {
      const query = searchQuery.toLowerCase()
      setFilteredPokemon(
        allPokemon.filter(
          (pokemon) =>
            pokemon.name.toLowerCase().includes(query) ||
            pokemon.id.toString().includes(query)
        )
      )
    }
    setCurrentPage(1)
  }, [searchQuery, allPokemon])

  // Fast fetch: Loads the list without types first so it doesn't crash the browser
  const fetchInitialList = async () => {
    try {
      setLoading(true)
      const response = await fetch(
        `https://pokeapi.co/api/v2/pokemon?limit=${GEN7_MAX}&offset=0`
      )
      const data = await response.json()

      const basePokemonData = data.results.map((pokemon: any, index: number) => {
        const actualId = index + 1
        return {
          id: actualId,
          name: pokemon.name,
          url: pokemon.url,
          image: `https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/${actualId}.png`,
        }
      })

      setAllPokemon(basePokemonData)
      setFilteredPokemon(basePokemonData)
      setError('')
    } catch (err) {
      setError('Failed to fetch Pokemon data. Please try again.')
      console.error(err)
    } finally {
      setLoading(false)
    }
  }

  const totalCount = filteredPokemon.length
  const totalPages = Math.ceil(totalCount / ITEMS_PER_PAGE)
  const startIndex = (currentPage - 1) * ITEMS_PER_PAGE
  const endIndex = startIndex + ITEMS_PER_PAGE
  const currentPokemon = filteredPokemon.slice(startIndex, endIndex)

  const handleSearch = (e: React.ChangeEvent<HTMLInputElement>) => {
    setSearchQuery(e.target.value)
  }

  if (loading) {
    return <div className="loading">Loading Pokémon...</div>
  }

  return (
    <div>
      <div style={{ marginBottom: '2rem', textAlign: 'center' }}>
        <input
          type="text"
          placeholder="Search by name or ID..."
          value={searchQuery}
          onChange={handleSearch}
          className="search-input"
        />
      </div>

      {error && <div style={{ color: '#ff6b6b', textAlign: 'center' }}>{error}</div>}

      {totalCount === 0 && !error && (
        <div style={{ color: '#87ceeb', textAlign: 'center', padding: '2rem' }}>
          No Pokémon found matching "{searchQuery}"
        </div>
      )}

      {/* Restored your original 'pokemon-grid' class! */}
      <div className="pokemon-grid">
        {currentPokemon.map((pokemon) => (
          <PokemonCard key={pokemon.id} pokemon={pokemon} />
        ))}
      </div>

      {totalCount > 0 && (
        <div className="pagination">
          <button onClick={() => setCurrentPage(1)} disabled={currentPage === 1}>
            First
          </button>
          <button onClick={() => setCurrentPage((prev) => Math.max(prev - 1, 1))} disabled={currentPage === 1}>
            Previous
          </button>
          <span style={{ color: 'white', padding: '0.75rem 1rem' }}>
            Page {currentPage} of {totalPages}
          </span>
          <button onClick={() => setCurrentPage((prev) => Math.min(prev + 1, totalPages))} disabled={currentPage === totalPages}>
            Next
          </button>
          <button onClick={() => setCurrentPage(totalPages)} disabled={currentPage === totalPages}>
            Last
          </button>
        </div>
      )}
    </div>
  )
}

// Dedicated Card Component: Fetches its own types so we don't overload the API
function PokemonCard({ pokemon }: { pokemon: Pokemon }) {
  const [types, setTypes] = useState<string[]>([])

  useEffect(() => {
    async function fetchTypes() {
      try {
        const res = await fetch(pokemon.url)
        const data = await res.json()
        setTypes(data.types.map((t: any) => t.type.name))
      } catch (err) {
        console.error("Error fetching card types:", err)
      }
    }
    fetchTypes()
  }, [pokemon.url])

  return (
    <Link href={`/pokemon/${pokemon.id}`} className="pokemon-card">
      <div className="pokemon-image">
        <Image
          src={pokemon.image}
          alt={pokemon.name}
          width={150}
          height={150}
          onError={(e) => {
            e.currentTarget.src = 'https://via.placeholder.com/150?text=No+Image'
          }}
        />
      </div>
      <div className="pokemon-name">#{pokemon.id}</div>
      <div className="pokemon-name">{pokemon.name}</div>
      <div className="pokemon-types">
        {types.map((type) => (
          <span key={type} className={`type-badge type-${type}`}>
            {type}
          </span>
        ))}
      </div>
    </Link>
  )
}
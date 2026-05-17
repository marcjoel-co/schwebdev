import type { Metadata } from 'next'
import './globals.css'
import Image from 'next/image';

export const metadata: Metadata = {
  title: 'Pokedex - Gotta Catch Em All',
  description: 'A Next.js Pokedex app powered by PokeAPI',
  icons: {
    icon: '/pokeball.webp',
  },
}

export default function RootLayout({
  children,
}: {
  children: React.ReactNode
}) {
  return (
    <html lang="en">
      <head>
        <meta charSet="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
      </head>
      <body>
        <h1 className="navbar">
          <Image src="/pokeball.webp" alt="Pokeball" width={32} height={32} />
          Pokaydex
        </h1>
        <main>{children}</main>
        <footer className="footer">
          <p>Powered by <a href="https://pokeapi.co/" target="_blank" rel="noopener noreferrer">PokeAPI</a></p>
        </footer>
      </body>
    </html>
  )
}

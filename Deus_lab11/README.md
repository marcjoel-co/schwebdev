# Pokedex App

A modern Pokedex application built with **Next.js** and powered by the **PokeAPI**. Browse through Pokémon, view their details including height, weight, images, and links to the official API.

## Features

✨ **Key Features:**
- Browse all Pokémon from the official Pokedex
- View individual Pokémon details
- Display Pokémon image, height, and weight
- **NEW:** Multiple in-game sprite variants (Front, Back, Shiny, Shiny Back)
- **NEW:** Battle cry sound playback (when available)
- Responsive grid layout
- Pagination support for browsing
- Direct links to PokeAPI for each Pokémon
- Beautiful gradient UI with interactive cards

## Technologies Used

- **Next.js 14** - React framework for production
- **React 18** - UI library
- **TypeScript** - Type-safe JavaScript
- **PokeAPI** - Free Pokémon data API
- **CSS3** - Styling and animations

## Getting Started

### Prerequisites
- Node.js 16.x or higher
- npm or yarn package manager

### Installation

1. **Install dependencies:**
   ```bash
   npm install
   ```

2. **Run the development server:**
   ```bash
   npm run dev
   ```

3. **Open your browser:**
   Navigate to [http://localhost:3000](http://localhost:3000)

### Build for Production

```bash
npm run build
npm start
```

## Project Structure

```
deus_lab11/
├── app/
│   ├── api/              # API routes
│   ├── components/       # Reusable components
│   ├── pokemon/
│   │   └── [id]/
│   │       └── page.tsx  # Pokémon detail page
│   ├── layout.tsx        # Root layout with header/footer
│   ├── page.tsx          # Home page (Pokémon list)
│   └── globals.css       # Global styles
├── public/               # Static assets
├── next.config.js        # Next.js configuration
├── tsconfig.json         # TypeScript configuration
├── package.json          # Dependencies and scripts
└── README.md             # This file
```

## API Integration

This app uses the **PokeAPI** to fetch Pokémon data:

- **API Base:** `https://pokeapi.co/api/v2/`
- **Pokémon List:** `/pokemon?limit=20&offset=0`
- **Pokémon Detail:** `/pokemon/{id}`

### Data Displayed

**From Pokémon List:**
- Pokémon ID
- Pokémon Name
- Official Artwork Image

**From Pokémon Detail:**
- Height (in decimeters and meters)
- Weight (in hectograms and kilograms)
- Official artwork image
- **NEW:** In-game sprites with multiple variants
- **NEW:** Battle cry sound button
- Link to API endpoint

### In-Game Sprites

Click on the sprite variant buttons to switch between different sprite views:
- **Front** - Default front-facing sprite
- **Back** - Back-facing sprite from Pokémon battles
- **Shiny** - Shiny (rare) variant front sprite
- **Shiny Back** - Shiny variant back sprite

Sprites are displayed with pixel-perfect rendering for an authentic Game Boy look!

### Battle Cries

Click the **🔊 Battle Cry** button to hear the Pokémon's battle cry sound effect (when available). The sound files are sourced from the official PokeAPI repository. Note: Some Pokémon may not have audio available in all variants.

## How It Works

### Fetching Data

The app uses Next.js data fetching capabilities to retrieve Pokémon data client-side:

```typescript
// Fetch list of Pokémon
const response = await fetch(
  'https://pokeapi.co/api/v2/pokemon?limit=20&offset=0'
)

// Fetch individual Pokémon details
const response = await fetch(`https://pokeapi.co/api/v2/pokemon/{id}`)
```

### Image Handling

Pokémon images are fetched from multiple sources:

**Official Artwork:**
```
https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/{id}.png
```

**In-Game Sprites:**
The app displays sprites from the official PokeAPI sprites repository, including:
- Standard sprites (front/back)
- Shiny variants
- Multiple generations (if available)

### Battle Cry Audio

Battle cries are sourced from the PokeAPI cries repository:
```
https://raw.githubusercontent.com/PokeAPI/cries/main/cries/pokemon/other/latest/{id}.ogg
```

The app includes fallback audio sources to maximize compatibility:
- OGG format (latest)
- WAV format (legacy)
- Alternative locations

**Note:** Audio playback may be restricted in some browsers or network environments due to security policies.

## Usage

1. **View Pokémon List:** The home page displays Pokémon with pagination
2. **Navigate Pages:** Use First, Previous, Next, and Last buttons
3. **View Details:** Click any Pokémon card to see detailed information
4. **Explore Sprites:** 
   - Click the sprite variant buttons (Front, Back, Shiny, Shiny Back) to switch between different in-game sprite views
   - Sprites are displayed with pixel-perfect rendering
5. **Listen to Battle Cry:** Click the 🔊 Battle Cry button to play the Pokémon's cry sound
6. **View API Data:** Click "View on PokeAPI" to see the raw JSON data

## Styling

The app features:
- Gradient purple background
- Red Pokémon-themed navbar
- Responsive card grid layout
- Hover effects and animations
- Mobile-friendly design

## Performance

- Images are optimized using Next.js Image component
- Client-side rendering for dynamic data
- Pagination to limit data fetched per page
- Lazy loading of Pokémon images

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)

## Troubleshooting

### Images not loading?
- Check your internet connection
- The PokeAPI sprites repository must be accessible
- Ensure image remotePatterns are configured in next.config.js

### API errors?
- Verify PokeAPI is accessible at https://pokeapi.co/
- Check browser console for detailed error messages
- Rate limiting may apply if making too many requests

## Resources

- [PokeAPI Documentation](https://pokeapi.co/)
- [Next.js Documentation](https://nextjs.org/docs)
- [React Documentation](https://react.dev)
- [Data Fetching in Next.js](https://www.youtube.com/watch?v=e9-QSQk6zwQ)

## License

This project is open source and available under the MIT License.

## Contributing

Feel free to fork this project and submit pull requests for any improvements!

---

**Made with ❤️ using Next.js and PokeAPI**

# WebsiteSupermerge

This is the merged repository for the NovaHuman website, combining multiple repos into a mono repo for the new branding and design.

## Vision

The website is centered around Philippe Kung (Datakult) as the brand, focusing on Forward Deployed Engineers (FDE) and AI solutions. The bigger idea is to create a hub for FDE's, providing education, solutions for companies, and thought leadership in AI deployment.

## Branding

- New brand: NovaHuman (shortened to Nova)
- Focus: Philippe Kung as the archetype of FDE, providing solutions for companies and education for individuals.
- Gradient: fbbfaf -> ee846b (original gradient to use throughout the site)
- Design: Merger of two Figma files:
  - [Figma 1](https://www.figma.com/board/W89VMEyBoRdhy1zSY8YNOr/Diagram---Plastic-Minds-%F0%9F%9A%80?node-id=3726-7869&t=ODYHRzo4z2llXIGh-1)
  - [Figma 2 (Gamification)](https://www.figma.com/design/rDbw2OcU4ALzwMtiaOFOLB/Gamifying-Kit?node-id=902-14472&t=1D87sOQAZvdUvJsa-1)
- Style: Human-like elements, playful + professional + education and gamification, less intimidating high-tech, mix with high technology animations and graphics.

## Structure

- `new-website/`: Main Next.js project with the latest implementation
- `orignal-website/`: Previous version for reference
- `Brand/`: Content and design guidelines
  - `Content/`: Branding context, value propositions, taglines
  - `Design Guidelines/`: Design vision, animation guides, tool analysis
- `News&Stream/`: News and streaming features
- `Resources/`: Assets, documents, presentations

## Tech Stack

- Next.js 14, TypeScript, Tailwind CSS
- Framer Motion, Three.js, Radix UI components
- Supabase for backend, Vercel for deployment
- Lottie, React Player, various animation libraries

## For Devin 2.0

- **Merging Guidelines**: When merging repos, prioritize the new branding and gradient. Unify components to avoid duplicates (e.g., navbars).
- **Context Documents**: Use Brand/Content and Brand/Design Guidelines for copywriting and design decisions.
- **Focus Areas**: Emphasize Philippe Kung's personal brand, FDE concept, education, and B2B solutions.
- **Design Consistency**: Apply the new gradient, human-like elements, and gamification from Figma files.
- **Copyright and Specs**: Refer to context documents for decisions on which specs to keep from which repos.
- **Testing**: Ensure all pages, components, and integrations work smoothly.

## Development Workflow

- Use Graphite for managing stacked PRs.
- Follow CI/CD with Vercel for deployment.
- Test locally before pushing to GitHub.

## Key Features

- AI Education and Labs
- Video Platform
- Hackwire (news and streaming)
- Industries pages
- Contact and About sections

This repository is designed to provide Devin 2.0 with comprehensive context for making informed decisions on merging, branding, and development.

## OctoCode MCP Integration

This repository now includes OctoCode MCP integration for AI-powered code analysis and research. See `OCTOCODE_SETUP.md` for configuration details.

# OctoCode MCP Setup Guide

## Overview
OctoCode MCP provides AI-powered code analysis and research capabilities through the Model Context Protocol (MCP).

## Installation
✅ **Completed**: OctoCode MCP has been installed globally via npm.

## Configuration

### 1. GitHub Authentication
You need a GitHub Personal Access Token with the following scopes:
- `repo` - Full access to repositories
- `read:org` - Read organization membership
- `read:user` - Read user profile data

**Get your token:**
1. Go to https://github.com/settings/tokens
2. Click "Generate new token (classic)"
3. Select the required scopes
4. Copy the generated token

### 2. Set up Authentication

**Option A: Environment Variable (Recommended)**
```bash
# Windows PowerShell
$env:GITHUB_TOKEN="your_github_token_here"

# Windows Command Prompt
set GITHUB_TOKEN=your_github_token_here

# Linux/Mac
export GITHUB_TOKEN="your_github_token_here"
```

**Option B: Use GitHub CLI**
```bash
gh auth login
```

### 3. MCP Configuration
The `mcp_config.json` file has been created with the OctoCode MCP server configuration.

## Usage

### Available Tools
OctoCode MCP provides 8 specialized tools:

1. **Code Search** - Semantic search across repositories
2. **Repository Analysis** - Deep analysis of codebases
3. **Pattern Discovery** - Find coding patterns and best practices
4. **Dependency Analysis** - Understand package relationships
5. **Security Scanning** - Identify potential vulnerabilities
6. **Documentation Generation** - Auto-generate docs from code
7. **Code Metrics** - Performance and quality metrics
8. **Trend Analysis** - Track technology adoption

### Example Queries
- "Find React authentication patterns in popular repositories"
- "Analyze the security posture of this codebase"
- "Discover best practices for TypeScript error handling"
- "Generate documentation for this API"

## Troubleshooting

### Authentication Issues
- Verify your GitHub token has the correct scopes
- Check that the token is properly set in your environment
- Try using GitHub CLI: `gh auth login`

### MCP Connection Issues
- Ensure OctoCode MCP is installed: `npm list -g octocode-mcp`
- Check the MCP configuration in `mcp_config.json`
- Verify your AI assistant supports MCP protocol

## Resources
- [OctoCode MCP Repository](https://github.com/bgauryy/octocode-mcp)
- [Official Documentation](https://octocode.ai/)
- [MCP Protocol Documentation](https://modelcontextprotocol.io/)

## Next Steps
1. Set your GitHub token in the environment
2. Configure your AI assistant to use the MCP server
3. Start exploring code with AI-powered analysis!

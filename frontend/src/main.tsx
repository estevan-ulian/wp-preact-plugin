import { render } from 'preact'
import { App } from './app.tsx'
import { appConfig } from './core/config.ts'

render(<App />, appConfig.root)

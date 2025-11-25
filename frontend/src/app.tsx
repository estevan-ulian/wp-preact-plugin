import { appConfig } from './core/config'
import { SimpleCounter } from './components/SimpleCounter'
import './app.css'

export function App() {
  return (
    <div className='container'>

      {/* 
      The images inside `frontend/public` folder are copied as-is to the `dist` folder during build.
      You should call an image using the `appconfig.baseAssetsUrl` from backend (php).
      */}
      <img src={`${appConfig.baseAssetsUrl}/vite.svg`} />

      <h1>{appConfig.strings.example}</h1>

      <SimpleCounter />
    </div>
  )
}

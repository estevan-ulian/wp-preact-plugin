import { useState } from "preact/hooks"
import { appConfig } from "../../core/config"

import './styles.css'

export function SimpleCounter() {
  const [count, setCount] = useState(appConfig.strings.start_counter)

  return (
    <div className='counter'>
      <span>The value of count is: {count}</span>
      <button onClick={() => setCount(count + 1)}>Increment</button>
    </div>
  )
}
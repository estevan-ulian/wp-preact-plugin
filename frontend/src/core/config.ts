declare global {
  interface Window {
    wp_preact_plugin_args: {
      root: string;
      assets_url: string;
      strings: {
        example: string;
        start_counter: number;
      }
    }
  }
}

const wpPreactPluginArgs = window.wp_preact_plugin_args || {};

const root = document.getElementById(window.wp_preact_plugin_args.root || "app") as HTMLElement;

type StringsType = Window['wp_preact_plugin_args']['strings'];
// If you don't provide strings from PHP, use these defaults to avoid undefined errors in the app.
// This is useful for development using `npm run dev` command.
// To see the real strings from php, use `npm run build` and load the plugin in WordPress.
const strings = wpPreactPluginArgs.strings || {
  example: "Default example string",
  start_counter: 0,
} satisfies StringsType;

export const appConfig = Object.freeze({
  root,
  baseAssetsUrl: wpPreactPluginArgs.assets_url || '',
  strings: strings,
})
(() => {
  return {
    mixins: [bbn.cp.mixins.basic],
    data() {
      return {
        root: appui.plugins['appui-core'] + '/'
      };
    },
    computed: {
      mode(){
        return bbn.env.mode;
      },
      appMode(){
        if (this.mode === 'dev') {
          return bbn._("Application in development mode");
        }

        if (this.mode === 'prod') {
          return bbn._("Application in production mode");
        }

        if (this.mode === 'test') {
          return bbn._("Application in testing mode");
        }
      },
      powerColor(){
        if (this.mode === 'dev') {
          return 'var(--purple)';
        }

        if (this.mode === 'prod') {
          return 'var(--green)';
        }

        if (this.mode === 'dev') {
          return 'var(--blue)';
        }

        return '';
      },
    },
    methods: {
      clearStorage() {
        this.confirm(
          bbn._("Are you sure you want to delete the browser storage?"),
          () => {
            if (window.localStorage) {
              window.localStorage.removeItem('bbn-storage-version');
              document.location.reload();
            }
          },
          {zIndex: 1000}
        );
      },
      increaseVersions() {
        this.confirm(
          bbn._("Are you sure you want to increase all versions for all users?"),
          async () => {
            await bbn.fn.post(appui.plugins['appui-core'] + '/service/increase', {mode: 'all'});
            if (window.bbnSW) {
              await window.bbnSW.unregister();
            }

            await this.$nextTick();
            document.location.reload();
          },
          {zIndex: 1000}
        );
      },
      increaseCacheVersion() {
        this.confirm(
          bbn._("Are you sure you want to increase the cache version for all users?"),
          async () => {
            await bbn.fn.post(appui.plugins['appui-core'] + '/service/increase', {mode: 'cache'});
            if (window.bbnSW) {
              await window.bbnSW.unregister();
            }

            await this.$nextTick();
            document.location.reload();
          },
          {zIndex: 1000}
        );
      },
      increaseDbVersion() {
        this.confirm(
          bbn._("Are you sure you want to increase the db version for all users?"),
          async () => {
            await bbn.fn.post(appui.plugins['appui-core'] + '/service/increase', {mode: 'db'});
            document.location.reload();
          },
          {zIndex: 1000}
        );
      },
      increaseStorageVersion() {
        this.confirm(
          bbn._("Are you sure you want to increase the storage version for all users?"),
          async () => {
            await bbn.fn.post(appui.plugins['appui-core'] + '/service/increase', {mode: 'storage'});
            document.location.reload();
          },
          {zIndex: 1000}
        );
      },
    }
  }
})();
const { registerBlockType } = wp.blocks;
const { SelectControl } = wp.components;
const { useSelect } = wp.data;
const { __ } = wp.i18n;

registerBlockType("code1sprint-banner/banner", {
  title: __("Banner", "code1sprint-banner"),
  icon: "flag",
  category: "widgets",
  attributes: {
    bannerId: {
      type: "string",
    },
  },

  edit: function (props) {
    const { attributes, setAttributes } = props;

    const banners = useSelect((select) => {
      return select("core").getEntityRecords("postType", "code1sprint_banner", {
        per_page: -1,
        status: "published",
      });
    }, []);

    if (!banners) {
      return "Loading...";
    }

    const options = banners.map((banner) => ({
      value: banner.id.toString(),
      label: banner.title.rendered,
    }));

    options.unshift({
      value: "",
      label: __("Select a banner", "code1sprint-banner"),
    });

    return (
      <div className="code1sprint-banner-block">
        <SelectControl
          label={__("Select Banner", "code1sprint-banner")}
          value={attributes.bannerId}
          options={options}
          onChange={(value) => setAttributes({ bannerId: value })}
        />
      </div>
    );
  },

  save: function () {
    return null; // Dynamic block, rendered by PHP
  },
});
